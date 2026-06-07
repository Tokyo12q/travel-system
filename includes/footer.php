        </main>
    </div> <!-- .main-container -->
</div> <!-- .container-wrapper -->

<script>
    // Maintain sidebar scroll position across page reloads
    document.addEventListener("DOMContentLoaded", function() {
        const sidebar = document.getElementById('sidebar');
        if (sidebar) {
            // Restore scroll position
            if (sessionStorage.getItem('sidebarScroll')) {
                sidebar.scrollTop = sessionStorage.getItem('sidebarScroll');
            }

            // Save scroll position on scroll
            sidebar.addEventListener('scroll', function() {
                sessionStorage.setItem('sidebarScroll', sidebar.scrollTop);
            });
        }
    });
</script>

</body>
</html>
