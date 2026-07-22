(function () {
  function guard() {
    fetch('../../backend/api/admin_guard.php')
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (!data.success) {
          window.location.href = 'login.php';
        }
      })
      .catch(function () {
        window.location.href = 'login.php';
      });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', guard);
  } else {
    guard();
  }
})();
