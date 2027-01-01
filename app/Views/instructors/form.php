<?php
declare(strict_types=1);

/**
 * Instructor Registration / Editing Form
 */

$isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';
$baseUrl = rtrim(BASE_URL, '/');

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$isEdit = !empty($instructor['instructor_id']);
$instructorId = (int) ($instructor['instructor_id'] ?? 0);

$formAction = $isEdit
    ? $baseUrl . '/instructors/' . $instructorId . '/update'
    : $baseUrl . '/instructors';

$courseIds = array_map('intval', $courseIds ?? []);
$specializationIds = array_map('intval', $specializationIds ?? []);

$selectedCourseIds = $courseIds;
$selectedSpecializationIds = $specializationIds;

?>

<div class="container-fluid py-3"
     dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                <?= $isArabic
                    ? ($isEdit ? 'تعديل بيانات المدرب' : 'إضافة مدرب جديد')
                    : ($isEdit ? 'Edit Instructor' : 'Add New Instructor') ?>

            </h3>

            <div class="text-muted small">

                <?= $isArabic
                    ? 'البيانات الشخصية والمهنية والتخصصات والدورات التدريبية'
                    : 'Personal information, professional details and courses' ?>

            </div>

        </div>

        <a href="<?= $baseUrl ?>/instructors"
           class="btn btn-outline-secondary">

            <?= $isArabic ? 'العودة إلى المدربين' : 'Back to Instructors' ?>

        </a>

    </div>


    <!-- VALIDATION ERRORS -->
    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger">

            <?php foreach ($errors as $error): ?>

                <div><?= $e($error) ?></div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>


    <form method="POST"
          action="<?= $e($formAction) ?>">

        <input type="hidden"
               name="_token"
               value="<?= $e($csrfToken) ?>">


        <!-- PERSONAL INFORMATION -->
        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-white py-3">

                <h5 class="fw-bold mb-0">

                    <?= $isArabic
                        ? 'البيانات الشخصية'
                        : 'Personal Information' ?>

                </h5>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    <!-- ENGLISH NAME -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            <?= $isArabic
                                ? 'الاسم باللغة الإنجليزية'
                                : 'Full Name (English)' ?>

                        </label>

                        <input
                            type="text"
                            name="full_name"
                            class="form-control"
                            value="<?= $e($instructor['full_name'] ?? '') ?>"
                            maxlength="255"
                        >

                    </div>


                    <!-- ARABIC NAME -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            <?= $isArabic
                                ? 'الاسم باللغة العربية'
                                : 'Full Name (Arabic)' ?>

                        </label>

                        <input
                            type="text"
                            name="full_name_ar"
                            class="form-control"
                            dir="rtl"
                            value="<?= $e($instructor['full_name_ar'] ?? '') ?>"
                            maxlength="255"
                        >

                    </div>


                    <!-- EMAIL -->
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            <?= $isArabic ? 'البريد الإلكتروني' : 'Email' ?>

                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= $e($instructor['email'] ?? '') ?>"
                            maxlength="255"
                        >

                    </div>


                    <!-- MOBILE -->
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            <?= $isArabic ? 'الهاتف المحمول' : 'Mobile' ?>

                        </label>

                        <input
                            type="text"
                            name="mobile"
                            class="form-control"
                            value="<?= $e($instructor['mobile'] ?? '') ?>"
                            maxlength="50"
                        >

                    </div>


                    <!-- TELEPHONE -->
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            <?= $isArabic ? 'الهاتف الثابت' : 'Telephone' ?>

                        </label>

                        <input
                            type="text"
                            name="telephone"
                            class="form-control"
                            value="<?= $e($instructor['telephone'] ?? '') ?>"
                            maxlength="50"
                        >

                    </div>


                    <!-- NATIONALITY -->
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            <?= $isArabic ? 'الجنسية' : 'Nationality' ?>

                        </label>

                        <select name="nationality_id"
                                class="form-select">

                            <option value="">

                                <?= $isArabic
                                    ? 'اختر الجنسية'
                                    : 'Select Nationality' ?>

                            </option>

                            <?php foreach ($nationalities as $nationality): ?>

                                <option
                                    value="<?= (int) $nationality['nationality_id'] ?>"
                                    <?= (string) ($instructor['nationality_id'] ?? '') === (string) $nationality['nationality_id']
                                        ? 'selected'
                                        : '' ?>
                                >

                                    <?= $e(
                                        $isArabic &&
                                        !empty($nationality['nationality_name_ar'])
                                            ? $nationality['nationality_name_ar']
                                            : $nationality['nationality_name']
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- COUNTRY -->
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            <?= $isArabic ? 'الدولة' : 'Country' ?>

                        </label>

                        <select name="country_id"
                                class="form-select">

                            <option value="">

                                <?= $isArabic
                                    ? 'اختر الدولة'
                                    : 'Select Country' ?>

                            </option>

                            <?php foreach ($countries as $country): ?>

                                <option
                                    value="<?= (int) $country['country_id'] ?>"
                                    <?= (string) ($instructor['country_id'] ?? '') === (string) $country['country_id']
                                        ? 'selected'
                                        : '' ?>
                                >

                                    <?= $e(
                                        $isArabic &&
                                        !empty($country['country_name_ar'])
                                            ? $country['country_name_ar']
                                            : $country['country_name']
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- CITY -->
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            <?= $isArabic ? 'المدينة' : 'City' ?>

                        </label>

                        <input
                            type="text"
                            name="city"
                            class="form-control"
                            value="<?= $e($instructor['city'] ?? '') ?>"
                            maxlength="100"
                        >

                    </div>


                    <!-- ADDRESS -->
                    <div class="col-12">

                        <label class="form-label fw-semibold">

                            <?= $isArabic ? 'العنوان' : 'Address' ?>

                        </label>

                        <textarea
                            name="address"
                            class="form-control"
                            rows="2"
                        ><?= $e($instructor['address'] ?? '') ?></textarea>

                    </div>

                </div>

            </div>

        </div>


        <!-- PROFESSIONAL BIOGRAPHY -->
        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-white py-3">

                <h5 class="fw-bold mb-0">

                    <?= $isArabic
                        ? 'النبذة المهنية'
                        : 'Professional Biography' ?>

                </h5>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            <?= $isArabic
                                ? 'النبذة باللغة الإنجليزية'
                                : 'Biography (English)' ?>

                        </label>

                        <textarea
                            name="bio"
                            class="form-control"
                            rows="5"
                        ><?= $e($instructor['bio'] ?? '') ?></textarea>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            <?= $isArabic
                                ? 'النبذة باللغة العربية'
                                : 'Biography (Arabic)' ?>

                        </label>

                        <textarea
                            name="bio_ar"
                            class="form-control"
                            rows="5"
                            dir="rtl"
                        ><?= $e($instructor['bio_ar'] ?? '') ?></textarea>

                    </div>

                </div>

            </div>

        </div>


        <!-- SPECIALIZATIONS -->
        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-white py-3">

                <h5 class="fw-bold mb-0">

                    <?= $isArabic
                        ? 'التخصصات المهنية'
                        : 'Professional Specializations' ?>

                </h5>

            </div>

            <div class="card-body">

                <input
                    type="text"
                    id="specializationSearch"
                    class="form-control mb-3"
                    placeholder="<?= $isArabic
                        ? 'ابحث عن تخصص...'
                        : 'Search specializations...' ?>"
                >

                <div id="specializationList"
                     class="row g-2">

                    <?php foreach ($specializations as $specialization): ?>

                        <?php
                        $specializationId = (int) $specialization['specialization_id'];

                        $specializationName = $isArabic &&
                            !empty($specialization['specialization_name_ar'])
                                ? $specialization['specialization_name_ar']
                                : $specialization['specialization_name'];
                        ?>

                        <div class="col-md-6 col-lg-4 specialization-item"
                             data-search="<?= $e(
                                 $specialization['specialization_name']
                                 . ' '
                                 . ($specialization['specialization_name_ar'] ?? '')
                             ) ?>">

                            <label class="border rounded p-2 w-100 d-flex gap-2 align-items-center">

                                <input
                                    type="checkbox"
                                    class="form-check-input mt-0 specialization-checkbox"
                                    name="specialization_ids[]"
                                    value="<?= $specializationId ?>"
                                    <?= in_array(
                                        $specializationId,
                                        $selectedSpecializationIds,
                                        true
                                    ) ? 'checked' : '' ?>
                                >

                                <span><?= $e($specializationName) ?></span>

                            </label>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="form-text mt-2">

                    <?= $isArabic
                        ? 'يمكن اختيار أكثر من تخصص.'
                        : 'You can select multiple specializations.' ?>

                </div>

            </div>

        </div>


        <!-- COURSES PROVIDED -->
        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-white py-3">

                <h5 class="fw-bold mb-1">

                    <?= $isArabic
                        ? 'الدورات التدريبية التي يقدمها المدرب'
                        : 'Courses Provided by the Instructor' ?>

                </h5>

                <div class="text-muted small">

                    <?= $isArabic
                        ? 'اختر جميع الدورات التي يستطيع المدرب تقديمها.'
                        : 'Select all courses the instructor is qualified to provide.' ?>

                </div>

            </div>

            <div class="card-body">

                <!-- COURSE SEARCH -->
                <input
                    type="text"
                    id="courseSearch"
                    class="form-control mb-3"
                    placeholder="<?= $isArabic
                        ? 'ابحث عن دورة تدريبية...'
                        : 'Search training courses...' ?>"
                >


                <!-- SELECTED COURSES -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">

                        <?= $isArabic
                            ? 'الدورات المحددة'
                            : 'Selected Courses' ?>

                    </label>

                    <div id="selectedCourseTags"
                         class="d-flex flex-wrap gap-2">

                        <span class="text-muted small"
                              id="noSelectedCourses">

                            <?= $isArabic
                                ? 'لم يتم اختيار دورات بعد.'
                                : 'No courses selected yet.' ?>

                        </span>

                    </div>

                </div>


                <hr>


                <!-- AVAILABLE COURSES -->
                <div id="courseList"
                     class="row g-2">

                    <?php foreach ($courses as $course): ?>

                        <?php
                        $courseId = (int) $course['course_id'];

                        $courseName = $isArabic &&
                            !empty($course['course_title_ar'])
                                ? $course['course_title_ar']
                                : $course['course_title'];

                        $courseSearchText =
                            $course['course_title']
                            . ' '
                            . ($course['course_title_ar'] ?? '');
                        ?>

                        <div class="col-md-6 col-lg-4 course-item"
                             data-search="<?= $e($courseSearchText) ?>">

                            <label class="border rounded p-2 w-100 d-flex gap-2 align-items-center">

                                <input
                                    type="checkbox"
                                    class="form-check-input mt-0 course-checkbox"
                                    name="course_ids[]"
                                    value="<?= $courseId ?>"
                                    data-title="<?= $e($courseName) ?>"
                                    <?= in_array(
                                        $courseId,
                                        $selectedCourseIds,
                                        true
                                    ) ? 'checked' : '' ?>
                                >

                                <span><?= $e($courseName) ?></span>

                            </label>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="form-text mt-3">

                    <?= $isArabic
                        ? 'يمكن ربط المدرب بعدد غير محدود من الدورات التدريبية.'
                        : 'An instructor can be associated with multiple training courses.' ?>

                </div>

            </div>

        </div>


        <!-- NOTES -->
        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-white py-3">

                <h5 class="fw-bold mb-0">

                    <?= $isArabic ? 'ملاحظات داخلية' : 'Internal Notes' ?>

                </h5>

            </div>

            <div class="card-body">

                <textarea
                    name="notes"
                    class="form-control"
                    rows="3"
                ><?= $e($instructor['notes'] ?? '') ?></textarea>

            </div>

        </div>


        <!-- FORM ACTIONS -->
        <div class="d-flex flex-wrap gap-2 mb-4">

            <button type="submit"
                    class="btn btn-primary px-4">

                <?= $isArabic
                    ? ($isEdit ? 'حفظ التعديلات' : 'حفظ المدرب')
                    : ($isEdit ? 'Save Changes' : 'Save Instructor') ?>

            </button>

            <a href="<?= $baseUrl ?>/instructors"
               class="btn btn-outline-secondary">

                <?= $isArabic ? 'إلغاء' : 'Cancel' ?>

            </a>

        </div>

    </form>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // COURSE SEARCH
    // ==========================================

    const courseSearch = document.getElementById('courseSearch');

    const courseItems = document.querySelectorAll('.course-item');

    const courseCheckboxes = document.querySelectorAll('.course-checkbox');

    const selectedCourseTags =
        document.getElementById('selectedCourseTags');

    const noSelectedCourses =
        document.getElementById('noSelectedCourses');


    function updateSelectedCourses() {

        selectedCourseTags.innerHTML = '';

        const selected = Array.from(courseCheckboxes)
            .filter(checkbox => checkbox.checked);

        if (selected.length === 0) {

            selectedCourseTags.innerHTML =
                '<span class="text-muted small">'
                + <?= json_encode(
                    $isArabic
                        ? 'لم يتم اختيار دورات بعد.'
                        : 'No courses selected yet.'
                ) ?>
                + '</span>';

            return;
        }

        selected.forEach(checkbox => {

            const tag = document.createElement('span');

            tag.className =
                'badge bg-primary-subtle text-primary border '
                + 'd-inline-flex align-items-center gap-2 p-2';

            const title = document.createElement('span');

            title.textContent = checkbox.dataset.title;

            const remove = document.createElement('button');

            remove.type = 'button';

            remove.className = 'btn-close';

            remove.style.fontSize = '0.55rem';

            remove.setAttribute(
                'aria-label',
                'Remove course'
            );

            remove.addEventListener('click', function () {

                checkbox.checked = false;

                updateSelectedCourses();

            });

            tag.appendChild(title);

            tag.appendChild(remove);

            selectedCourseTags.appendChild(tag);

        });

    }


    courseSearch.addEventListener('input', function () {

        const query = this.value.toLowerCase().trim();

        courseItems.forEach(item => {

            const searchText =
                item.dataset.search.toLowerCase();

            item.style.display =
                searchText.includes(query) ? '' : 'none';

        });

    });


    courseCheckboxes.forEach(checkbox => {

        checkbox.addEventListener(
            'change',
            updateSelectedCourses
        );

    });


    updateSelectedCourses();


    // ==========================================
    // SPECIALIZATION SEARCH
    // ==========================================

    const specializationSearch =
        document.getElementById('specializationSearch');

    const specializationItems =
        document.querySelectorAll('.specialization-item');


    specializationSearch.addEventListener('input', function () {

        const query = this.value.toLowerCase().trim();

        specializationItems.forEach(item => {

            const searchText =
                item.dataset.search.toLowerCase();

            item.style.display =
                searchText.includes(query) ? '' : 'none';

        });

    });

});
</script>
