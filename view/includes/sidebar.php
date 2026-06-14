 <aside class="sidebar" id="sidebar">
     <div class="brand">
         <h1>Digital<span>Shelf</span></h1>
     </div>

     <nav class="nav-menu" role="navigation">
         <ul>
             <a href="./studentdashboard.php" class="nav-item active" style="text-decoration: none;">
                 <li data-section="dashboard"><i class="fas fa-home"></i>
                     <span>Dashboard</span>
                 </li>
             </a>
             <a href="./materials.php" class="nav-item" style="text-decoration: none;">
                 <li data-section="materials"><i class="fas fa-book"></i> <span>Materials</span>
                 </li>
             </a>

             <a href="./announcement.php" class="nav-item" style="text-decoration: none;">
                 <li data-section="announcements"><i class="fas fa-bell"></i>
                     <span>Announcements</span>
                 </li>
             </a>
             <a href="./profile.php" class="nav-item" style="text-decoration: none;">
                 <li data-section="profile"><i class="fas fa-user"></i> <span>Profile</span></li>
             </a>
             <a href="./settings.php" class="nav-item" style="text-decoration: none;">
                 <li data-section="settings"><i class="fas fa-cog"></i> <span>Settings</span></li>
             </a>
         </ul>
     </nav>

     <div class="sidebar-bottom">
         <form action="../includes/LogOutController.php" method="POST">
             <a href="../includes/LogOutController.php"><button class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button></a>
         </form>
     </div>
 </aside>

 <script>
     let links = document.querySelectorAll(".nav-item");

     document.addEventListener("DOMContentLoaded", () => {
         const currentPage = window.location.pathname.split("/").pop();

         links.forEach(link => {
             if (link.getAttribute("href") === "./" + currentPage) {
                 link.classList.add("active");
             }
             else{
                link.classList.remove("active")
             }
         });
     });
 </script>