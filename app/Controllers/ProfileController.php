<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->userModel = new UserModel();
    }

    /**
     * Display the logged-in user's profile
     */
    public function show()
    {
        $userId = (int) session('id');
        $user = $this->userModel->find($userId);

        if ($user === null) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Your account could not be found.');
        }

        return view('profile/show', ['user' => $user]);
    }

    /**
     * Show the profile edit form with pre-populated fields
     */
    public function edit()
    {
        $userId = (int) session('id');
        $user = $this->userModel->find($userId);

        if ($user === null) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Your account could not be found.');
        }

        return view('profile/edit', [
            'user' => $user,
            'errors' => session('errors') ?? [],
        ]);
    }

    /**
     * Process and save profile updates
     */
    public function update()
    {
        $userId = (int) session('id');
        $user = $this->userModel->find($userId);

        if ($user === null) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Your account could not be found.');
        }

        // Define validation rules for profile update
        $rules = [
            'name'       => 'required|min_length[3]|max_length[100]',
            'email'      => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'student_id' => 'permit_empty|max_length[20]',
            'course'     => 'permit_empty|max_length[100]',
            'year_level' => 'permit_empty|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'section'    => 'permit_empty|max_length[50]',
            'phone'      => 'permit_empty|max_length[20]',
            'address'    => 'permit_empty',
            'profile_image' => 'permit_empty|is_image[profile_image]|mime_in[profile_image,image/jpeg,image/jpg,image/png,image/webp]|max_size[profile_image,2048]',
        ];

        $messages = [
            'name' => [
                'required'   => 'The name field is required.',
                'min_length' => 'The name must be at least 3 characters long.',
                'max_length' => 'The name must not exceed 100 characters.',
            ],
            'email' => [
                'required'   => 'The email field is required.',
                'valid_email' => 'Please enter a valid email address.',
                'is_unique'  => 'This email address is already registered.',
            ],
            'year_level' => [
                'integer'    => 'The year level must be a number.',
                'greater_than_equal_to' => 'The year level must be between 1 and 5.',
                'less_than_equal_to' => 'The year level must be between 1 and 5.',
            ],
            'profile_image' => [
                'is_image' => 'The profile image must be a valid image file.',
                'mime_in' => 'The profile image must be JPEG, PNG, or WebP format.',
                'max_size' => 'The profile image must not exceed 2 MB.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Handle image upload
        $file = $this->request->getFile('profile_image');
        $updateData = [
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'student_id' => $this->request->getPost('student_id') ?? null,
            'course'     => $this->request->getPost('course') ?? null,
            'year_level' => $this->request->getPost('year_level') ?? null,
            'section'    => $this->request->getPost('section') ?? null,
            'phone'      => $this->request->getPost('phone') ?? null,
            'address'    => $this->request->getPost('address') ?? null,
        ];

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            // Delete old image if it exists
            if (! empty($user['profile_image'])) {
                $oldImagePath = FCPATH . 'uploads/profiles/' . $user['profile_image'];
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Generate unique filename: avatar_{userId}_{timestamp}.{ext}
            $ext = $file->getExtension();
            $newFileName = 'avatar_' . $userId . '_' . time() . '.' . $ext;

            // Move file to upload directory
            $file->move(FCPATH . 'uploads/profiles/', $newFileName);

            $updateData['profile_image'] = $newFileName;
        } else {
            // Keep the old image filename if no new file uploaded
            $updateData['profile_image'] = $user['profile_image'];
        }

        // Update user in database
        if (! $this->userModel->updateProfile($userId, $updateData)) {
            return redirect()->back()->withInput()->with('error', 'Failed to update profile. Please try again.');
        }

        // Update session data so navbar reflects changes immediately
        session()->set([
            'id'         => $user['id'],
            'name'       => $updateData['name'],
            'email'      => $updateData['email'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to('/profile')->with('success', 'Profile updated successfully!');
    }
}
