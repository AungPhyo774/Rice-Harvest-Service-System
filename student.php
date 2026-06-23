<?php
// Include the Database connection file
require_once "db.php";

// Get the database connection

$con = Database::getConnection();
if($_SERVER["REQUEST_METHOD"]=="POST")
{
// Collect the form data from POST request
$academic_year = $_POST['academic_year'];
$specialization = $_POST['specialization'];
$roll_number = $_POST['roll_number'];
$university_registration_number = $_POST['university_registration_number'];
$university_entry_number = $_POST['university_entry_number'];

// Student Information
$student_name_mm = $_POST['student_name_mm'];
$student_name_en = $_POST['student_name_en'];
$ethnicity_student = $_POST['ethnicity_student'];
$religion_student = $_POST['religion_student'];
$birthplace_student = $_POST['birthplace_student'];
$state_region_student = $_POST['state_region_student'];
$nrc_student = $_POST['nrc_student'];
$dob_student = $_POST['dob_student'];
$permanent_address = $_POST['permanent_address'];

// Father Information
$father_name_mm = $_POST['father_name_mm'];
$father_name_en = $_POST['father_name_en'];
$ethnicity_father = $_POST['ethnicity_father'];
$religion_father = $_POST['religion_father'];
$birthplace_father = $_POST['birthplace_father'];
$state_region_father = $_POST['state_region_father'];
$nrc_father = $_POST['nrc_father'];
$father_job_details = $_POST['father_job_details'];

// Mother Information
$mother_name_mm = $_POST['mother_name_mm'];
$mother_name_en = $_POST['mother_name_en'];
$ethnicity_mother = $_POST['ethnicity_mother'];
$religion_mother = $_POST['religion_mother'];
$birthplace_mother = $_POST['birthplace_mother'];
$state_region_mother = $_POST['state_region_mother'];
$nrc_mother = $_POST['nrc_mother'];
$mother_job_details = $_POST['mother_job_details'];

// Exam Records (Exam 1 as an example, repeat for all exams)
$exam_1 = $_POST['exam_1'];
$subject_1 = $_POST['subject_1'];
$roll_1 = $_POST['roll_1'];
$year_1 = $_POST['year_1'];
$result_1 = $_POST['result_1'];

// Image Uploads (Handle file upload separately)
$student_photo = $_FILES['student_photo']['name'];
$student_nrc_fphoto = $_FILES['student_nrc_fphoto']['name'];
$student_nrc_bphoto = $_FILES['student_nrc_bphoto']['name'];
$father_nrc_fphoto = $_FILES['father_nrc_fphoto']['name'];
$father_nrc_bphoto = $_FILES['father_nrc_bphoto']['name'];
$mother_nrc_fphoto = $_FILES['mother_nrc_fphoto']['name'];
$mother_nrc_bphoto = $_FILES['mother_nrc_bphoto']['name'];
$household_table_photo = $_FILES['household_table_photo']['name'];

// Insert SQL query (without prepared statements)
$sql = "INSERT INTO student_application (
    academic_year,
    specialization,
    roll_number,
    university_registration_number,
    university_entry_number,
    student_name_mm,
    student_name_en,
    ethnicity_student,
    religion_student,
    birthplace_student,
    state_region_student,
    nrc_student,
    dob_student,
    permanent_address,
    father_name_mm,
    father_name_en,
    ethnicity_father,
    religion_father,
    birthplace_father,
    state_region_father,
    nrc_father,
    father_job_details,
    mother_name_mm,
    mother_name_en,
    ethnicity_mother,
    religion_mother,
    birthplace_mother,
    state_region_mother,
    nrc_mother,
    mother_job_details,
    exam_1,
    subject_1,
    roll_1,
    year_1,
    result_1,
    student_photo,
    student_nrc_fphoto,
    student_nrc_bphoto,
    father_nrc_fphoto,
    father_nrc_bphoto,
    mother_nrc_fphoto,
    mother_nrc_bphoto,
    household_table_photo,
    created_at
) VALUES (
    '$academic_year',
    '$specialization',
    '$roll_number',
    '$university_registration_number',
    '$university_entry_number',
    '$student_name_mm',
    '$student_name_en',
    '$ethnicity_student',
    '$religion_student',
    '$birthplace_student',
    '$state_region_student',
    '$nrc_student',
    '$dob_student',
    '$permanent_address',
    '$father_name_mm',
    '$father_name_en',
    '$ethnicity_father',
    '$religion_father',
    '$birthplace_father',
    '$state_region_father',
    '$nrc_father',
    '$father_job_details',
    '$mother_name_mm',
    '$mother_name_en',
    '$ethnicity_mother',
    '$religion_mother',
    '$birthplace_mother',
    '$state_region_mother',
    '$nrc_mother',
    '$mother_job_details',
    '$exam_1',
    '$subject_1',
    '$roll_1',
    '$year_1',
    '$result_1',
    '$student_photo',
    '$student_nrc_fphoto',
    '$student_nrc_bphoto',
    '$father_nrc_fphoto',
    '$father_nrc_bphoto',
    '$mother_nrc_fphoto',
    '$mother_nrc_bphoto',
    '$household_table_photo',
    NOW()
)";
$result=$con->query($sql);
// Execute the query
if ($result) {
    echo "New record created successfully";
} else {
    echo "Error: " ;
}

// Close the connection
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Application Form</title>
</head>
<body>
    <h1>Student Application Form</h1>
    <form  method="POST" enctype="multipart/form-data">
        <fieldset>
            <legend>Student Information</legend>
            <label for="academic_year">Academic Year:</label>
            <input type="text" id="academic_year" name="academic_year" required><br>

            <label for="specialization">Specialization:</label>
            <input type="text" id="specialization" name="specialization" required><br>

            <label for="roll_number">Roll Number:</label>
            <input type="text" id="roll_number" name="roll_number" required><br>

            <label for="university_registration_number">University Registration Number:</label>
            <input type="text" id="university_registration_number" name="university_registration_number" required><br>

            <label for="university_entry_number">University Entry Number:</label>
            <input type="text" id="university_entry_number" name="university_entry_number" required><br>
        </fieldset>

        <fieldset>
            <legend>Student Personal Information</legend>
            <label for="student_name_mm">Student Name (Burmese):</label>
            <input type="text" id="student_name_mm" name="student_name_mm" required><br>

            <label for="student_name_en">Student Name (English):</label>
            <input type="text" id="student_name_en" name="student_name_en" required><br>

            <label for="ethnicity_student">Ethnicity:</label>
            <input type="text" id="ethnicity_student" name="ethnicity_student" required><br>

            <label for="religion_student">Religion:</label>
            <input type="text" id="religion_student" name="religion_student" required><br>

            <label for="birthplace_student">Birthplace:</label>
            <input type="text" id="birthplace_student" name="birthplace_student" required><br>

            <label for="state_region_student">State/Region:</label>
            <input type="text" id="state_region_student" name="state_region_student" required><br>

            <label for="nrc_student">NRC:</label>
            <input type="text" id="nrc_student" name="nrc_student" required><br>

            <label for="dob_student">Date of Birth:</label>
            <input type="date" id="dob_student" name="dob_student" required><br>

            <label for="permanent_address">Permanent Address:</label>
            <textarea id="permanent_address" name="permanent_address" required></textarea><br>
        </fieldset>

        <fieldset>
            <legend>Father's Information</legend>
            <label for="father_name_mm">Father's Name (Burmese):</label>
            <input type="text" id="father_name_mm" name="father_name_mm" required><br>

            <label for="father_name_en">Father's Name (English):</label>
            <input type="text" id="father_name_en" name="father_name_en" required><br>

            <label for="ethnicity_father">Father's Ethnicity:</label>
            <input type="text" id="ethnicity_father" name="ethnicity_father" required><br>

            <label for="religion_father">Father's Religion:</label>
            <input type="text" id="religion_father" name="religion_father" required><br>

            <label for="birthplace_father">Father's Birthplace:</label>
            <input type="text" id="birthplace_father" name="birthplace_father" required><br>

            <label for="state_region_father">Father's State/Region:</label>
            <input type="text" id="state_region_father" name="state_region_father" required><br>

            <label for="nrc_father">Father's NRC:</label>
            <input type="text" id="nrc_father" name="nrc_father" required><br>

            <label for="father_job_details">Father's Job Details:</label>
            <textarea id="father_job_details" name="father_job_details" required></textarea><br>
        </fieldset>

        <fieldset>
            <legend>Mother's Information</legend>
            <label for="mother_name_mm">Mother's Name (Burmese):</label>
            <input type="text" id="mother_name_mm" name="mother_name_mm" required><br>

            <label for="mother_name_en">Mother's Name (English):</label>
            <input type="text" id="mother_name_en" name="mother_name_en" required><br>

            <label for="ethnicity_mother">Mother's Ethnicity:</label>
            <input type="text" id="ethnicity_mother" name="ethnicity_mother" required><br>

            <label for="religion_mother">Mother's Religion:</label>
            <input type="text" id="religion_mother" name="religion_mother" required><br>

            <label for="birthplace_mother">Mother's Birthplace:</label>
            <input type="text" id="birthplace_mother" name="birthplace_mother" required><br>

            <label for="state_region_mother">Mother's State/Region:</label>
            <input type="text" id="state_region_mother" name="state_region_mother" required><br>

            <label for="nrc_mother">Mother's NRC:</label>
            <input type="text" id="nrc_mother" name="nrc_mother" required><br>

            <label for="mother_job_details">Mother's Job Details:</label>
            <textarea id="mother_job_details" name="mother_job_details" required></textarea><br>
        </fieldset>

        <fieldset>
            <legend>Exam Records</legend>
            <!-- Exam 1 -->
            <label for="exam_1">Exam 1:</label>
            <input type="text" id="exam_1" name="exam_1" required><br>

            <label for="subject_1">Subject 1:</label>
            <input type="text" id="subject_1" name="subject_1" required><br>

            <label for="roll_1">Roll Number 1:</label>
            <input type="text" id="roll_1" name="roll_1" required><br>

            <label for="year_1">Year 1:</label>
            <input type="text" id="year_1" name="year_1" required><br>

            <label for="result_1">Result 1:</label>
            <input type="text" id="result_1" name="result_1" required><br>

            <!-- Exam 2 -->
            <label for="exam_2">Exam 2:</label>
            <input type="text" id="exam_2" name="exam_2" required><br>

            <label for="subject_2">Subject 2:</label>
            <input type="text" id="subject_2" name="subject_2" required><br>

            <label for="roll_2">Roll Number 2:</label>
            <input type="text" id="roll_2" name="roll_2" required><br>

            <label for="year_2">Year 2:</label>
            <input type="text" id="year_2" name="year_2" required><br>

            <label for="result_2">Result 2:</label>
            <input type="text" id="result_2" name="result_2" required><br>

            <!-- Repeat for other exams (3, 4, 5) as needed -->
        </fieldset>

        <fieldset>
            <legend>Image Uploads</legend>
            <label for="student_photo">Student Photo:</label>
            <input type="file" id="student_photo" name="student_photo" accept="image/*" required><br>

            <label for="student_nrc_fphoto">Student NRC Front Photo:</label>
            <input type="file" id="student_nrc_fphoto" name="student_nrc_fphoto" accept="image/*" required><br>

            <label for="student_nrc_bphoto">Student NRC Back Photo:</label>
            <input type="file" id="student_nrc_bphoto" name="student_nrc_bphoto" accept="image/*" required><br>

            <label for="father_nrc_fphoto">Father's NRC Front Photo:</label>
            <input type="file" id="father_nrc_fphoto" name="father_nrc_fphoto" accept="image/*" required><br>

            <label for="father_nrc_bphoto">Father's NRC Back Photo:</label>
            <input type="file" id="father_nrc_bphoto" name="father_nrc_bphoto" accept="image/*" required><br>

            <label for="mother_nrc_fphoto">Mother's NRC Front Photo:</label>
            <input type="file" id="mother_nrc_fphoto" name="mother_nrc_fphoto" accept="image/*" required><br>

            <label for="mother_nrc_bphoto">Mother's NRC Back Photo:</label>
            <input type="file" id="mother_nrc_bphoto" name="mother_nrc_bphoto" accept="image/*" required><br>

            <label for="household_table_photo">Household Table Photo:</label>
            <input type="file" id="household_table_photo" name="household_table_photo" accept="image/*" required><br>
        </fieldset>

        <fieldset>
            <legend>Submission</legend>
            <button type="submit">Submit Application</button>
        </fieldset>
    </form>
</body>
</html>
