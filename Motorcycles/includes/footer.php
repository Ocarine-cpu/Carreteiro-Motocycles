  </main>

  <footer class="bg-dark text-light text-center py-4 mt-5 sombra-suave">
    <div class="container">
      <p class="mb-1">&copy; <?= date('Y') ?> Carreteiro Motorcycles — Todos os direitos reservados.</p>
      <p class="small mb-0">Desenvolvido por <strong>Davi Amaro</strong>.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.querySelectorAll('[data-tema-toggle]').forEach(btn => {
      btn.addEventListener('click', () => {
        const root = document.documentElement;
        const atual = root.getAttribute('data-bs-theme');
        const novo = atual === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-bs-theme', novo);
        localStorage.setItem('mb-tema', novo);
      });
    });
  </script>
</body>
</html>
