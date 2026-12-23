LANGUAGE SWITCHING PATCH
========================

This ZIP contains complete replacement files and one new controller for the
existing training-center-v1 project.

FILES TO COPY
-------------
1. app/Core/Auth.php                         (overwrite)
2. app/Models/UserModel.php                  (overwrite)
3. app/Views/layouts/app.php                 (overwrite)
4. routes/web.php                            (overwrite)
5. app/Controllers/LanguageController.php    (new file)

INSTALLATION
------------
1. Make a backup copy of the four existing files listed above.
2. Extract this ZIP into the project root:
   D:\xampp\htdocs\training-center-v1\
3. Allow Windows to merge folders and overwrite the four existing files.
4. Confirm that LanguageController.php is placed in app/Controllers/.
5. Sign in and use the English / العربية selector in the top bar.

DATABASE
--------
No SQL change is required. This code uses the existing users.preferred_language
column (ENUM('en','ar')).

BEHAVIOR
--------
- The selected language is saved to the signed-in user's database record.
- The session language is updated immediately.
- The layout switches the HTML lang and dir attributes between LTR and RTL.
- Existing translated labels in the layout switch language. Other page content
  will need translations separately.

IMPORTANT
---------
This ZIP is based on the current versions of these files retrieved from the
public training-center-v1 repository, with the language-switching changes added.
It does not modify your local project automatically.
