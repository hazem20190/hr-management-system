 <!-- JavaScript Libraries -->
 <script src="{{ main_path() . asset('docs/lib/jquery/jquery-3.4.1.min.js') }}"></script>
 <script src="{{ main_path() . asset('docs/lib/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
 <script src="{{ main_path() . asset('docs/lib/easing/easing.min.js') }}"></script>
 <script src="{{ main_path() . asset('docs/lib/highlight/highlight.min.js') }}"></script>

 <!-- Template Javascript -->
 <script src="{{ main_path() . asset('docs/js/main.js') }}"></script>
 <script>
     document.addEventListener('DOMContentLoaded', function() {
         const accordion = document.getElementById('sidebar-accordion');
         if (!accordion) return;

         const collapses = accordion.querySelectorAll('.collapse');
         const buttons = accordion.querySelectorAll('[data-bs-toggle="collapse"]');

         buttons.forEach(function(button) {
             button.addEventListener('click', function() {
                 const targetSelector = this.getAttribute('data-bs-target');
                 const target = document.querySelector(targetSelector);
                 if (!target) return;

                 if (target.classList.contains('show')) {
                     const instance = bootstrap.Collapse.getInstance(target) || new bootstrap
                         .Collapse(target, {
                             toggle: false
                         });
                     instance.hide();
                     return;
                 }

                 collapses.forEach(function(collapse) {
                     if (collapse !== target && collapse.classList.contains('show')) {
                         const instance = bootstrap.Collapse.getInstance(collapse) ||
                             new bootstrap.Collapse(collapse, {
                                 toggle: false
                             });
                         instance.hide();
                     }
                 });

                 const instance = bootstrap.Collapse.getInstance(target) || new bootstrap
                     .Collapse(target, {
                         toggle: false
                     });
                 instance.show();
             });
         });
     });

     // ─── Active sidebar link on scroll ───
     document.addEventListener('DOMContentLoaded', function() {
         const sections = document.querySelectorAll('section[id]');
         const sidebarLinks = document.querySelectorAll('.btn-toggle-nav a');

         if (!sections.length || !sidebarLinks.length) return;

         // Add a data attribute to each sidebar link to know which section it targets
         sidebarLinks.forEach(function(link) {
             const href = link.getAttribute('href');
             if (href && href.startsWith('#')) {
                 link.dataset.targetId = href.substring(1);
             } else if (href && href.includes('#')) {
                 link.dataset.targetId = href.split('#')[1];
             }
         });

         // Expand the parent collapse of the active link
         function expandParent(link) {
             const collapse = link.closest('.collapse');
             if (collapse && !collapse.classList.contains('show')) {
                 const bsCollapse = new bootstrap.Collapse(collapse, {
                     toggle: false
                 });
                 bsCollapse.show();
             }
         }

         function updateActiveLink() {
             let currentId = '';
             const scrollPos = window.scrollY + 120; // offset

             sections.forEach(function(section) {
                 const top = section.offsetTop;
                 const height = section.offsetHeight;
                 if (scrollPos >= top && scrollPos < top + height) {
                     currentId = section.getAttribute('id');
                 }
             });

             sidebarLinks.forEach(function(link) {
                 link.classList.remove('active-doc');
                 link.style.color = '';
                 link.style.fontWeight = '';
             });

             if (currentId) {
                 sidebarLinks.forEach(function(link) {
                     if (link.dataset.targetId === currentId) {
                         link.classList.add('active-doc');
                         link.style.color = '#16a34a';
                         link.style.fontWeight = '700';
                         expandParent(link);
                     }
                 });
             }
         }

         window.addEventListener('scroll', updateActiveLink);
         updateActiveLink();
     });
 </script>
