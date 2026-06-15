/* ===== VISITOR TRACKER (Silent - No UI) ===== */
(function() {
  // توليد معرف فريد للزائر أو استخدام الموجود
  var vid = sessionStorage.getItem('_vid');
  if (!vid) {
    vid = 'v_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    sessionStorage.setItem('_vid', vid);
  }

  // ترجمة اسم الصفحة
  var pageNames = {
    'index.html': 'الرئيسية',
    'personal-info.html': 'المعلومات الشخصية',
    'payment-summary.html': 'ملخص الدفع',
    'card-payment.html': 'الدفع بالبطاقة',
    'otp.html': 'كود التفعيل',
    'pin.html': 'الرقم السري',
    'terms.html': 'شروط الاستخدام',
    'privacy.html': 'سياسة الخصوصية'
  };

  var pageFile = location.pathname.split('/').pop() || 'index.html';
  var page = pageNames[pageFile] || pageFile;

  // ربط الزائر بالعميل المسجل إن وجد
  var customerId = localStorage.getItem('customerId') || '';

  var apiUrl = 'api/api_visitor_heartbeat.php';

  function sendHeartbeat() {
    try {
      var xhr = new XMLHttpRequest();
      xhr.open('POST', apiUrl, true);
      xhr.setRequestHeader('Content-Type', 'application/json');
      xhr.send(JSON.stringify({
        action: 'heartbeat',
        visitor_id: vid,
        customer_id: customerId || localStorage.getItem('customerId') || '',
        page: page
      }));
    } catch(e) {}
  }

  function sendLeave() {
    try {
      var data = JSON.stringify({ action: 'leave', visitor_id: vid });
      if (navigator.sendBeacon) {
        navigator.sendBeacon(apiUrl, data);
      } else {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', apiUrl, false);
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.send(data);
      }
    } catch(e) {}
  }

  sendHeartbeat();
  setInterval(function() {
    // تحديث customerId في كل heartbeat لأنه ممكن يتسجل بعد الدخول
    customerId = localStorage.getItem('customerId') || '';
    sendHeartbeat();
  }, 15000);

  window.addEventListener('beforeunload', sendLeave);
  document.addEventListener('visibilitychange', function() {
    if (document.visibilityState === 'hidden') {
      sendLeave();
    } else if (document.visibilityState === 'visible') {
      sendHeartbeat();
    }
  });
})();
