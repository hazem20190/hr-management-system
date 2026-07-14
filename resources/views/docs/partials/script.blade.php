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
 </script>
