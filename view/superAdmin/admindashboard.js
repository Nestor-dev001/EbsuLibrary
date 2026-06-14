const menuToggle = document.querySelector('.menu-toggle');
const sidebar = document.querySelector('.sidebar');

menuToggle.addEventListener('click', () => {
    sidebar.classList.add('active');
});

window.addEventListener('click', function (e) {
    if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
        sidebar.classList.remove('active');
    }

});

let showingAll = false;

function loadStudents(limit = 5) {
    $.get('./fetch_students.php', function (data) {
        console.log(data);
        const students = data;
        let rows = '';

        const displayed = limit > 0 ? students.slice(0, limit) : students;

        displayed.forEach((student, index) => {
            const isBlocked = student.status?.toLowerCase() === 'blocked';
            const blockIcon = isBlocked ? 'bx bx-lock' : 'bx  bx-lock-keyhole-open-alt';
            const statusClass = student.status?.toLowerCase();
            rows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${student.username}</td>
                            <td>${student.email}</td>
                            <td>${student.faculty}</td>
                            <td>${student.department}</td>
                            <td>${student.level}</td>
                            <td>${student.matric}</td>
                            <td><span class="status ${statusClass}">${student.status}</span></td>
                            <td>
                                <button class="block-btn" data-id="${student.id}" data-status="${student.status}">
                                    <i class="${blockIcon}"></i>
                                </button>
                            </td>
                        </tr>
                    `;

        });



        if (students.length === 0) {
            rows = `<tr><td colspan="8" style="text-align:center;">No students found</td></tr>`;
        }

        $('#studentsTableBody').html(rows);
    }, 'json');
}

$(document).ready(function () {
    loadStudents(5);

    $('#viewBtn').on('click', function () {
        if (showingAll) {
            loadStudents(5);
            $(this).text('View All');
        } else {
            loadStudents(0);
            $(this).text('View Less');
        }
        showingAll = !showingAll;
    });

    $(document).on('click', '.block-btn', function () {
        const studentId = $(this).data('id');
        const currentStatus = $(this).data('status');

        const newStatus = currentStatus.toLowerCase() === 'blocked' ? 'active' : 'blocked';

        $.post('./update_student_status.php', {
            id: studentId,
            status: newStatus
        }, function (response) {
            if (response.success) {
                loadStudents(showingAll ? 0 : 5);
            } else {
                alert(response.error || 'Failed to update status.');
            }
        }, 'json');
    });
});


let showingAllAdmins = false;

function loadAdmins(limit = 5) {
    $.get('./fetch_admins.php', function (data) {
        
        const admins = data;
        // console.lgo(admins);
        let rows = '';

        const displayed = limit > 0 ? admins.slice(0, limit) : admins;

        displayed.forEach((admin, index) => {
            const isBlocked = admin.status?.toLowerCase() === 'blocked';
            const blockIcon = isBlocked ? 'bx bx-lock' : 'bx bx-lock-open-alt';
            const statusClass = admin.status?.toLowerCase();

            rows += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${admin.username}</td>
                    <td>${admin.email}</td>
                    <td>${admin.course}</td>
                    <td><span class="status ${statusClass}">${admin.status}</span></td>
                    <td>
                        <button class="block-admin-btn" data-id="${admin.id}" data-status="${admin.status}">
                            <i class="${blockIcon}"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        if (admins.length === 0) {
            rows = `<tr><td colspan="6" style="text-align:center;">No admins found</td></tr>`;
        }

        $('#adminsTableBody').html(rows);
    }, 'json');
}

$(document).ready(function () {
    loadAdmins(5);

    $('#viewAdminBtn').on('click', function () {
        if (showingAllAdmins) {
            loadAdmins(5);
            $(this).text('View All');
        } else {
            loadAdmins(0);
            $(this).text('View Less');
        }
        showingAllAdmins = !showingAllAdmins;
    });

    $(document).on('click', '.block-admin-btn', function () {
        const adminId = $(this).data('id');
        const currentStatus = $(this).data('status');
        const newStatus = currentStatus.toLowerCase() === 'blocked' ? 'active' : 'blocked';

        $.post('./update_admin_status.php', {
            id: adminId,
            status: newStatus
        }, function (response) {
            if (response.success) {
                loadAdmins(showingAllAdmins ? 0 : 5);
            } else {
                alert(response.error || 'Failed to update admin status.');
            }
        }, 'json');
    });
});




document.addEventListener("DOMContentLoaded", () => {
    const currentPage = window.location.pathname.split("/").pop();
    const links = document.querySelectorAll(".nav ul li a");

    links.forEach(link => {
        if (link.getAttribute("href") === currentPage) {
            link.parentElement.classList.add("active");
        }
    });
});




