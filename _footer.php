    </div><!-- /content-area -->
</div><!-- /main-content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleTheme() {
    const html = document.documentElement;
    const isDark = html.getAttribute('data-theme') === 'dark';
    html.setAttribute('data-theme', isDark ? 'light' : 'dark');
    document.getElementById('themeIcon').className = isDark ? 'fas fa-sun' : 'fas fa-moon';
    localStorage.setItem('theme', isDark ? 'light' : 'dark');
}
const savedTheme = localStorage.getItem('theme') || 'dark';
document.documentElement.setAttribute('data-theme', savedTheme);
document.getElementById('themeIcon').className = savedTheme === 'light' ? 'fas fa-sun' : 'fas fa-moon';

function toggleSidebar()  { document.getElementById('sidebar').classList.toggle('open'); document.getElementById('sidebarOverlay').classList.toggle('show'); }
function closeSidebar()   { document.getElementById('sidebar').classList.remove('open'); document.getElementById('sidebarOverlay').classList.remove('show'); }

function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    const color = type==='success'?'#00c48a':type==='error'?'#ff4d6d':'#00d4ff';
    const icon  = type==='success'?'check-circle':type==='error'?'exclamation-circle':'info-circle';
    const toast = document.createElement('div');
    toast.style.cssText = `background:var(--card);border:1px solid var(--border);border-left:3px solid ${color};color:var(--text);padding:13px 17px;border-radius:11px;margin-bottom:9px;display:flex;align-items:center;gap:10px;font-size:.88rem;animation:slideIn .3s ease;min-width:270px;box-shadow:0 8px 24px rgba(0,0,0,.3)`;
    toast.innerHTML = `<i class="fas fa-${icon}" style="color:${color}"></i> ${message}`;
    container.appendChild(toast);
    setTimeout(() => { toast.style.opacity='0'; toast.style.transition='opacity .3s'; setTimeout(()=>toast.remove(),300); }, 3500);
}
const urlP = new URLSearchParams(window.location.search);
if (urlP.get('success')) showToast(decodeURIComponent(urlP.get('success')), 'success');
if (urlP.get('error'))   showToast(decodeURIComponent(urlP.get('error')),   'error');
</script>
<style>
@keyframes slideIn { from{transform:translateX(100%);opacity:0} to{transform:translateX(0);opacity:1} }
</style>
</body>
</html>
