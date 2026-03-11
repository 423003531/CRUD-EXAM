**PROGRAMMING ACTIVITY**

Web Systems & Technologies

**Activity 2: Student Profile Page — CodeIgniter 4**

| Student Name: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_ | Date: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_ |
| :---- | :---- |
| Student ID / Section: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_ | **Time Limit: 2 Hours** |

**📋  Activity Overview**

In this activity, you will extend your existing CodeIgniter 4 CRUD project by adding a Student Profile Page. This page will allow logged-in students to view their personal information, update their details, and upload a profile photo that is stored in the database.

**This activity focuses on three real-world full-stack skills:**

* Reading and displaying data tied to a logged-in user (session-aware queries)

* Handling HTTP file uploads securely in CI4

* Persisting file references in a relational database

**✅  Prerequisites**

Before starting, make sure your CI4 CRUD exam project is working correctly:

* Login and registration are functional

* Session management (AuthFilter) is active

* You can access the /dashboard route when logged in

* Your database is named ci4\_crud\_exam and the users table exists

**STEP 1 — Update the Database**

Run the provided SQL migration file to add the new profile columns to your users table.

Open phpMyAdmin (or your MySQL terminal) and run:

mysql \-u root \-p ci4\_crud\_exam \< profile\_migration.sql

**Or copy and paste the SQL manually. The following columns will be added to users:**

* student\_id  VARCHAR(20) — e.g. 2021-00123

* course      VARCHAR(100) — e.g. BSIT, BSCS

* year\_level  TINYINT — 1 to 5

* section     VARCHAR(50) — e.g. IT3A

* phone       VARCHAR(20) — e.g. 09XX-XXX-XXXX

* address     TEXT — student's home address

* profile\_image  VARCHAR(255) — filename of uploaded image (e.g. avatar\_1.jpg)

**⚠️  The actual image file is stored in the folder:**

public/uploads/profiles/

The database only stores the filename, not the full path or binary data.

**STEP 2 — Update UserModel**

Open app/Models/UserModel.php and make two changes:

**A.  Add all new columns to the $allowedFields array:**

protected $allowedFields \= \[

    'name', 'email', 'password',

    'student\_id', 'course', 'year\_level',

    'section', 'phone', 'address', 'profile\_image',

\];

**B.  Add a custom updateProfile() method:**

public function updateProfile(int $userId, array $data): bool

{

    return $this-\>update($userId, $data);

}

This method is a thin wrapper around CI4's built-in update(). It makes the controller code more readable.

**STEP 3 — Add Profile Routes**

Open app/Config/Routes.php. Inside the protected group (the one using AuthFilter), add:

$routes-\>get('/profile',         'ProfileController::show');

$routes-\>get('/profile/edit',    'ProfileController::edit');

$routes-\>post('/profile/update', 'ProfileController::update');

Also add a Profile link to the navbar in app/Views/layouts/main.php so users can navigate to their profile easily.

**STEP 4 — Create ProfileController**

Create a new file: app/Controllers/ProfileController.php

Your controller must have exactly three public methods:

**4.1  show() — Display Profile**

* Get the logged-in user's ID from session('user')\['id'\]

* Use $userModel-\>find($userId) to get fresh data from the database

* Pass the $user array to the view: profile/show

* If the user is not found, destroy the session and redirect to /login

**4.2  edit() — Show Edit Form**

* Get the logged-in user's ID from session

* Fetch the user from the database

* Pass $user to the view: profile/edit

* The form must be pre-populated — the view uses old('field', $user\['field'\]) so values are remembered after validation failures too

**4.3  update() — Process Form Submission**

**This is the most complex method. Follow these steps in order:**

1. Get the logged-in user's ID and fetch their current record.

2. Run server-side validation on all text fields. The email rule must exclude the current user from the uniqueness check:      'email' \=\> 'required|valid\_email|is\_unique\[users.email,id,{$userId}\]'

3. If validation fails, redirect back with errors and old input.

4. Handle the image upload:        
   **a.** Get the file: $file \= $this-\>request-\>getFile('profile\_image')        
   **b.** Check $file-\>isValid() && \!$file-\>hasMoved()        
   **c.** Validate: is\_image, mime\_in (jpg/png/webp), max\_size (2048KB)        
   **d.** If an old image exists, delete it from the filesystem with unlink()        
   **e.** Generate a unique filename: 'avatar\_' . $userId . '\_' . time() . '.' . $ext        
   **f.** Move to: FCPATH . 'uploads/profiles/'

5. Build the $updateData array with all fields \+ the new filename (or keep old).

6. Call $userModel-\>updateProfile($userId, $updateData).

7. Update the session so the navbar name updates immediately.

8. Set a flash success message and redirect to /profile.

**STEP 5 — Create the Profile Views**

**5.1  app/Views/profile/show.php — Profile Display**

Extend the layouts/main.php template and display all student fields:

* A circular profile image (or placeholder icon if none uploaded)

* Student name, email, course, year level, section

* Student ID, phone number, address

* Account created and last updated timestamps

* An 'Edit Profile' button that links to /profile/edit

Use Bootstrap's dl/dt/dd tags or a card with rows for a clean layout.

For the profile image, use:

\<img src="\<?= base\_url('uploads/profiles/' . esc($user\['profile\_image'\])) ?\>"\>

Always wrap in a check: if (\! empty($user\['profile\_image'\])) to avoid broken image links.

**5.2  app/Views/profile/edit.php — Edit Form**

Important rules for this form:

* The \<form\> tag MUST have enctype="multipart/form-data" — without this, the uploaded file will never reach PHP

* Use old('field', esc($user\['field'\])) as the value for every input to preserve both old input and current DB values

* Add a file input: \<input type="file" name="profile\_image" accept="image/\*"\>

* Show a live preview of the selected image using a JavaScript FileReader before the form is submitted

* Show validation errors next to each field using the is-invalid Bootstrap class

Live preview JavaScript pattern:

const reader \= new FileReader();

reader.onload \= (e) \=\> { document.getElementById('preview').src \= e.target.result; };

reader.readAsDataURL(event.target.files\[0\]);

**📁  Files You Need to Create / Modify**

| File / Path | Purpose |
| :---- | :---- |
| profile\_migration.sql | Run this SQL to add new columns to your users table |
| app/Config/Routes.php | Add the 3 new profile routes inside the protected group |
| app/Models/UserModel.php | Add new profile fields to $allowedFields; add updateProfile() method |
| app/Controllers/ProfileController.php | New controller: show(), edit(), update() with image upload logic |
| app/Views/profile/show.php | Profile display page — avatar, student details, Bootstrap layout |
| app/Views/profile/edit.php | Edit form with file input, live preview JS, and all profile fields |

**📦  Submission Instructions**

* Submit your entire CI4 project folder as a .zip file

* Name your file: LASTNAME\_FIRSTNAME\_ProfileActivity.zip

* Include your updated database exported as a .sql file

* Include a short README noting your database name and login credentials for testing

* Upload to the class portal before the end of the session

* Be prepared to demonstrate your profile page live if asked

**📊  Grading Rubric — Student Profile Page Activity**

**Total: 100 Points  |  Passing Score: 75 Points**

| Criteria | Excellent (4) | Good (3) | Satisfactory (2) | Needs Improvement (1) |
| ----- | ----- | ----- | ----- | ----- |
| **Profile Display Page(20 pts)** | Profile page is polished with avatar, all student fields shown cleanly. Layout is fully responsive using Bootstrap cards/dl tags | Profile page shows all fields with minor layout issues | Profile page shows some fields; layout is basic or unstyled | Profile page is missing or shows only the name/email |
| **Edit / Update Functionality(20 pts)** | Edit form is pre-populated with all current values. All fields save correctly to the database. Success flash message shown after save | Edit form works but 1–2 fields do not pre-populate or save correctly | Edit form opens but updates do not persist to database | Edit form is not implemented or is non-functional |
| **Profile Image Upload(25 pts)** | Image uploads correctly, is stored in public/uploads/profiles/, filename saved to DB, displayed on profile page. Live JS preview before submit works | Image uploads and saves but preview or display on profile page has issues | Image upload attempt made but file is not saved or not displayed | Image upload is not implemented |
| **Server-Side Validation(15 pts)** | Name/email required, email uniqueness check excludes own email (is\_unique\[users.email,id,{$id}\]), image type/size validated | Validation present but missing the self-exclusion email uniqueness rule | Only basic required validation present; image not validated | No validation on the update form |
| **Routes & Controller Structure(10 pts)** | Three clean routes defined (GET /profile, GET /profile/edit, POST /profile/update), all protected by AuthFilter, follows CI4 MVC convention | Routes defined but one is missing or not protected by AuthFilter | Routes work but controller logic is mostly in the view | No proper routing; links direct to wrong pages |
| **Bootstrap UI Quality(5 pts)** | Consistent Bootstrap 5 template: navbar link for Profile added, responsive two-column layout, file input styled, preview visible | Bootstrap used but layout is inconsistent with the rest of the app | Minimal Bootstrap; no layout structure | No Bootstrap used |
| **Code Quality & Comments(5 pts)** | Code is clean, follows PSR conventions, meaningful comments on controller logic (especially image handling steps) | Some comments present; minor code style issues | Very few comments; code is hard to follow | No comments; messy code |

**Score Summary**

| Profile Display Page | 20 pts |
| :---- | :---: |
| Edit / Update Functionality | 20 pts |
| Profile Image Upload | 25 pts |
| Server-Side Validation | 15 pts |
| Routes & Controller Structure | 10 pts |
| Bootstrap UI Quality | 5 pts |
| Code Quality & Comments | 5 pts |
| **TOTAL** | **100** |

**✔  Student Self-Check Before Submitting**

Check each item before you submit:

| ☐ | profile\_migration.sql was run and new columns exist in the users table |
| :---: | :---- |
| ☐ | UserModel $allowedFields includes all profile fields including profile\_image |
| ☐ | Three profile routes are defined and protected by AuthFilter |
| ☐ | ProfileController::show() loads fresh data from DB and passes it to the view |
| ☐ | ProfileController::edit() pre-populates the form with old() and current DB values |
| ☐ | ProfileController::update() validates email with is\_unique self-exclusion rule |
| ☐ | Image upload: old file is deleted before saving new one with unlink() |
| ☐ | Uploaded image saved to public/uploads/profiles/ and filename saved to DB |
| ☐ | profile/show.php shows circular avatar or placeholder if no image uploaded |
| ☐ | profile/edit.php form has enctype='multipart/form-data' |
| ☐ | Live JavaScript image preview works before form submission |
| ☐ | Navbar has a working 'My Profile' link |
| ☐ | Validation errors display correctly next to each field |
| ☐ | Success flash message appears after a successful update |

| Prepared by: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_ Instructor / Professor | Noted by: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_ Department Head |
| :---- | :---- |

