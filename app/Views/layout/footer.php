<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inisialisasi AOS (Animasi Scroll)
        AOS.init({ duration: 1000, once: true });

        // Menghilangkan Loader setelah halaman siap
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');
        });

        // Efek Klik Link yang halus
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                if (this.hostname === window.location.hostname) {
                    document.body.classList.remove('loaded');
                }
            });
        });
    </script>
</body>
</html>