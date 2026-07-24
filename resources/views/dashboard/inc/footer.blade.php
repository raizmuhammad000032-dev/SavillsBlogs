   <!-- FOOTER -->
   <footer class="cyber-footer">
       <div class="container text-center text-md-start">
           <small>© 2026 MR Blog Pro</small>
       </div>
   </footer>
   <script>
       function toggleTheme() {
           document.body.classList.toggle("light-mode");

           // save preference
           if (document.body.classList.contains("light-mode")) {
               localStorage.setItem("theme", "light");
           } else {
               localStorage.setItem("theme", "dark");
           }
       }

       // load saved theme on page load
       window.onload = function() {
           if (localStorage.getItem("theme") === "light") {
               document.body.classList.add("light-mode");
           }
       }
   </script>
   <script>
       const links = document.querySelectorAll(".sidebar-link");

       links.forEach(link => {
           link.addEventListener("click", function() {

               // remove active from all
               links.forEach(l => l.classList.remove("active"));

               // add active to clicked
               this.classList.add("active");

           });
       });
   </script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

   </body>

   </html>
