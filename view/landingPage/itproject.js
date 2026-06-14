const loginBtn = document.getElementById('loginBtn');
const dropdown = document.getElementById('loginDropdown');

loginBtn.addEventListener('click', () => {
  dropdown.style.display = dropdown.style.display === 'flex' ? 'none' : 'flex';
});

window.addEventListener('click', (e) => {
  if (!loginBtn.contains(e.target) && !dropdown.contains(e.target)) {
    dropdown.style.display = 'none';
  }
});

// sidebar
let links = document.getElementById("links");
let menuIcon = document.getElementById("menus");

menuIcon.addEventListener("click", () => {
  links.classList.toggle('show');
})
// 
window.addEventListener('click', (event) => {
  if (!links.contains(event.target) && !menuIcon.contains(event.target)){
    links.classList.remove('show');
  }
});