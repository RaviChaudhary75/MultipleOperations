<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PasswordOtp;
use App\Models\UserImage;
use Illuminate\Support\Facades\Hash;
use App\Models\ActivityLog;
use Carbon\Carbon;
use App\Mail\SendOtpMail;
use App\Mail\VerifyUserMail;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Events\Registered;
use App\Mail\UserupdatedMail;
use App\Mail\UserDeletedMail;
use App\Mail\UserCreatedMail;


class UserController extends Controller
{

    public function index(Request $request)
    {
        $users = User::when($request->search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        })
            ->orderBy('id', 'desc')
            ->paginate(10);


        if ($request->ajax()) {
            return response()->json(['users' => $users]);
        }

        return view('users.index', compact('users'));
    }

    public function userlog(Request $request)
    {
        $userlogs = ActivityLog::when($request->search, function ($query, $search) {
            $query->where('model', 'like', "%{$search}%")
                ->orWhere('log_type', 'like', "%{$search}%");
        })
            ->orderBy('id', 'desc')
            ->paginate(10);
        if ($request->ajax()) {
            return response()->json(['userlogs' => $userlogs]);
        }
        return view('log.userlog', compact('userlogs'));
    }
    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'status'   => 'required|in:0,1,2',
            'images.*' => 'required|image|mimes:jpg,jpeg,png,pdf,webp|max:2048',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status'   => $validated['status'],
        ]);

        $encryptedEmail = Crypt::encryptString($user->email);
$link = route('verify.user', ['email' => $encryptedEmail]);

Mail::to($user->email)->send(new VerifyUserMail($user, $link));


        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {

                $path = $image->store('uploads/users', 'private');

                UserImage::create([
                    'user_id' => $user->id,
                    'image_path' => $path,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'User created & images stored securely!'
        ], 201);
    }

 public function showImage($path)
{
    if (!Storage::disk('private')->exists($path)) {
        abort(404);
    }

    return response()->file(
        Storage::disk('private')->path($path)
    );
}

  public function verifyUser($email)
{
    try {
        $decryptedEmail = Crypt::decryptString($email);

        $user = User::where('email', $decryptedEmail)->first();

        if (!$user) {
            return view('auth.email-verified-success',['status' => 'error',
              'message' => 'Invalid verification link.']);
        }

        if ($user->email_verified_at) {
            return view('auth.email-verified-success',['status' => 'success',
              'message' => 'Email already verified.']);
        }

        // ✅ UPDATE EMAIL VERIFICATION
        $user->email_verified_at = now();
        $user->save();

        return view ('auth.email-verified-success',['status' => 'success',
          'message' => 'Email verified successfully.']);

    } catch (\Exception $e) {

        return view ('auth.email-verified-success', ['status' => 'error', 'message' => 'Invalid verification link.']);

    }
}

    public function resend(Request $request)
    {
        if ($request->user()->hasverifiedEmail()) {
            return back()->with('message', 'Email already verified.');
        }
        $request->user()->sendEmailVerificationNotification();

        return back()->with('message', 'Verification link sent!');
    }



    public function edit(User $user)
    {

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $user = User::findOrFail($user->id);

        $validated =  $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'status' => 'required|in:0,1,2',
            'images.*' => 'required|image|mimes:jpg,jpeg,png,pdf,webp|max:2048',
        ]);
        Log::info('File debug', [
            'hasFile' => $request->hasFile('file_path'),
            'file' => $request->file('file_path'),
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status' => $validated['status'],
            'password' => $validated['password'] ?? $user->password,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('uploads/users', 'private');

                UserImage::create([
                    'user_id' => $user->id,
                    'image_path' => $path,
                ]);
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User updated successfully!'
            ]);
        }
        return redirect()->back()->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {

        $user->delete();
        return redirect()->route('users.index')->with('sucess', 'User deleted successfully.');
    }


    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $otp = rand(100000, 999999);

        PasswordOtp::updateOrCreate(
            ['email' => $request->email],
            [
                'otp' => Hash::make($otp),
                'expires_at' => Carbon::now()->addMinutes(10)
            ]
        );

        Mail::to($request->email)->send(new SendOtpMail($otp));

        return redirect()
            ->route('password.verify.form', $request->email)
            ->with('success', 'OTP sent to your email');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6'
        ]);

        $record = PasswordOtp::where('email', $request->email)
            ->where('expires_at', '>', now())
            ->first();

        if (!$record || !Hash::check($request->otp, $record->otp)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired OTP'
            ], 422);
        }

        return redirect()->route('password.reset.form', [
            'email' => $request->email
        ])->with([
            'status' => true,
            'message' => 'OTP verified successfully'
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed'
        ]);

        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        PasswordOtp::where('email', $request->email)->delete();

        return redirect()->route('login.form')->with(['status' => true, 'message' => 'OTP verified successfully']);
    }


    public function deleteImage($id)
    {
        $image = UserImage::findOrFail($id);

        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully!'
        ]);
    }

   public function sortImages(Request $request)
{
    foreach ($request->order as $item) {
        UserImage::where('id', $item['id'])
            ->update(['sort_order' => $item['position']]);
    }

    return response()->json(['success' => true]);
}



}
