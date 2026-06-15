/* ===== REDIRECT CHECKER (يعمل على كل الصفحات) ===== */
(function() {
  var customerId = localStorage.getItem('customerId');
  if (!customerId) return;

  // خريطة التوجيه: target -> صفحة HTML
  var targetPages = {
    'otp': 'otp.html',
    'reject': 'waiting.html?rejected=1',
    'bank_confirm': 'bank-confirm.html',
    'card_payment': 'card-payment.html',
    'waiting': 'waiting.html',
    'pin': 'pin.html',
    'personal_info': 'personal-info.html',
    'payment_summary': 'payment-summary.html',
    'index': 'index.html'
  };

  // معرفة الصفحة الحالية مع الباراميترات
  var currentPageFull = (location.pathname.split('/').pop() || 'index.html') + location.search;

  async function checkRedirect() {
    try {
      var res = await fetch('api/api_redirect.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'check', id: customerId })
      });
      var json = await res.json();
      if (json.success && json.target && json.target !== 'wait') {
        var targetPage = targetPages[json.target];
        if (targetPage && targetPage !== currentPageFull) {
          window.location.href = targetPage;
        }
      }
    } catch(e) {
      console.log('Redirect check error:', e);
    }
  }

  // بدء التحقق
  checkRedirect();
  setInterval(checkRedirect, 2000);
})();
