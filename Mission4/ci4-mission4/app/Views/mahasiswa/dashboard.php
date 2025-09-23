<?= $this->extend('layout/dashboard_layout') ?>

<?= $this->section('content') ?>
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4>Ambil Mata Kuliah Baru</h4>
                </div>
                <div class="card-body">
                    <form id="enroll-form">
                        <p>Silakan pilih satu atau lebih mata kuliah yang ingin Anda ambil:</p>
                        
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 5%;" class="text-center">Pilih</th>
                                    <th style="width: 20%;">Kode MK</th>
                                    <th>Nama Mata Kuliah</th>
                                    <th style="width: 10%;" class="text-center">SKS</th>
                                </tr>
                            </thead>
                            <tbody id="course-checklist-body">
                                </tbody>
                        </table>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <h5 class="mb-0">Total SKS Dipilih: <span id="total-sks" class="badge bg-primary">0</span></h5>
                            <button type="submit" class="btn btn-success">Enroll Mata Kuliah Pilihan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let coursesData = <?= isset($courses) ? json_encode($courses) : '[]' ?>;
    const checklistBody = document.querySelector('#course-checklist-body');
    const totalSksSpan = document.querySelector('#total-sks');
    const enrollForm = document.querySelector('#enroll-form');
    const csrfTokenName = '<?= csrf_token() ?>';
    const csrfTokenValue = '<?= csrf_hash() ?>';

    const enrollModalElement = document.getElementById('confirmEnrollModal');
    const enrollModal = enrollModalElement ? new bootstrap.Modal(enrollModalElement) : null;
    const enrollSummaryList = document.querySelector('#enroll-summary-list');
    const enrollSummarySks = document.querySelector('#enroll-summary-sks');
    const confirmEnrollBtn = document.querySelector('#confirm-enroll-btn');

    function renderCourseChecklist() {
        if (!checklistBody) return;
        checklistBody.innerHTML = '';
        if (coursesData.length === 0) {
            checklistBody.innerHTML = '<tr><td colspan="4" class="text-center">Semua mata kuliah sudah Anda ambil atau tidak ada mata kuliah tersedia.</td></tr>';
            return;
        }
        coursesData.forEach(course => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="text-center">
                    <input class="form-check-input" type="checkbox" value="${course.course_id}" data-credits="${course.credits}" data-course-name="${course.course_name}">
                </td>
                <td>${course.course_id}</td>
                <td>${course.course_name}</td>
                <td class="text-center">${course.credits}</td>
            `;
            checklistBody.appendChild(row);
        });
    }

    if (checklistBody) {
        checklistBody.addEventListener('change', function(event) {
            if (event.target.type === 'checkbox') {
                let totalCredits = 0;
                const checkedBoxes = document.querySelectorAll('#course-checklist-body input:checked');
                checkedBoxes.forEach(box => {
                    totalCredits += parseInt(box.getAttribute('data-credits'));
                });
                if (totalSksSpan) totalSksSpan.textContent = totalCredits;
            }
        });
    }
    
    if (enrollForm) {
        enrollForm.addEventListener('submit', function(event) {
            event.preventDefault();
            const checkedBoxes = document.querySelectorAll('#course-checklist-body input:checked');
            if (checkedBoxes.length === 0) {
                alert('Silakan pilih minimal satu mata kuliah.');
                return;
            }
            if (!enrollModal) return;

            enrollSummaryList.innerHTML = '';
            let totalCredits = 0;
            checkedBoxes.forEach(box => {
                const courseName = box.getAttribute('data-course-name');
                const credits = parseInt(box.getAttribute('data-credits'));
                const listItem = document.createElement('li');
                listItem.className = 'list-group-item d-flex justify-content-between align-items-center';
                listItem.textContent = courseName;
                listItem.innerHTML += `<span class="badge bg-secondary">${credits} SKS</span>`;
                enrollSummaryList.appendChild(listItem);
                totalCredits += credits;
            });
            enrollSummarySks.textContent = totalCredits;
            enrollModal.show();
        });
    }

    if (confirmEnrollBtn) {
        confirmEnrollBtn.addEventListener('click', function() {
            const selectedCourses = [];
            const checkedBoxes = document.querySelectorAll('#course-checklist-body input:checked');
            checkedBoxes.forEach(box => { selectedCourses.push(box.value); });

            fetch('/mahasiswa/enroll/batch', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    [csrfTokenName]: csrfTokenValue
                },
                body: JSON.stringify({ courses: selectedCourses })
            })
            .then(response => response.json())
            .then(data => {
                if (enrollModal) enrollModal.hide();
                if (data.status === 'success') {
                    showNotification(data.message, 'success');

                    coursesData = coursesData.filter(course => !selectedCourses.includes(course.course_id));
                    
                    renderCourseChecklist();

                    if (totalSksSpan) totalSksSpan.textContent = '0';

                } else {
                    showNotification(data.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan saat mengirim data.', 'danger');
                if (enrollModal) enrollModal.hide();
            });
        });
    }
    
    renderCourseChecklist();
});
</script>
<?= $this->endSection() ?>