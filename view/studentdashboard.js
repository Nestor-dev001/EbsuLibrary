const menuBar = document.getElementById('sidebar-toggle');
const sidebar = document.getElementById('sidebar');

menuBar.addEventListener('click', () => {
    sidebar.classList.toggle('active');
});

window.addEventListener('click', function (e) {
    if (!sidebar.contains(e.target) && !menuBar.contains(e.target)) {
        sidebar.classList.remove('active');
    }
});


// Profile Modal Script
const modal = document.getElementById("editProfileModal");
const openBtn = document.getElementById("editProfileBtn");
const closeBtn = document.querySelector(".close-btn");

openBtn.onclick = () => {
    modal.style.display = "flex";
};

closeBtn.onclick = () => {
    modal.style.display = "none";
};

window.onclick = (event) => {
    if (event.target === modal) {
        modal.style.display = "none";
    }
};



