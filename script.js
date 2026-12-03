// زرار تخطي الفيديو التعريفي
var skipIntro = document.getElementById('skipIntro');
if (skipIntro) {
    document.body.style.overflow = 'hidden'; // نمنع الصفحة إنها تتزحلق والفيديو شغال
    skipIntro.onclick = function () {
        document.getElementById('intro').remove();
        document.body.style.overflow = '';
    };
}

// أزرار الشريط العلوي
document.querySelectorAll('.top-btn').forEach(function (btn) {
    btn.onclick = function () {
        window.location.href = btn.dataset.href;
    };
});

// زرار "احجز الآن": يختار الفيلم وينزل للفورم
document.querySelectorAll('.book-btn').forEach(function (btn) {
    btn.onclick = function () {
        document.getElementById('movieSelect').value = btn.dataset.id;
        fillDates();
        document.getElementById('booking').scrollIntoView();
        var nameInput = document.getElementById('name');
        if (nameInput) nameInput.focus();
    };
});

// تعبئة قائمة التواريخ حسب مدة عرض الفيلم
function fillDates() {
    var select = document.getElementById('show_date');
    var movie = document.getElementById('movieSelect');
    if (!movie.options.length) return;
    var count = Number(movie.options[movie.selectedIndex].dataset.days) || 10;
    var days = ['الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];
    select.innerHTML = '';
    for (var i = 0; i < count; i++) {
        var d = new Date();
        d.setDate(d.getDate() + i);
        var m = d.getMonth() + 1, day = d.getDate();
        var value = d.getFullYear() + '-' + (m < 10 ? '0' + m : m) + '-' + (day < 10 ? '0' + day : day);
        select.add(new Option(days[d.getDay()] + ' ' + day + '/' + m, value));
    }
}

document.getElementById('movieSelect').onchange = fillDates;
fillDates();

// التحقق قبل الإرسال
document.getElementById('bookingForm').onsubmit = function (e) {
    var nameInput = document.getElementById('name');
    var emailInput = document.getElementById('email');
    var seats = Number(document.getElementById('seats').value);
    var error = '';

    if (nameInput && nameInput.value.trim().length < 3) {
        error = 'اكتب الاسم (3 حروف على الأقل)';
    } else if (emailInput && (emailInput.value.indexOf('@') == -1 || emailInput.value.indexOf('.') == -1)) {
        error = 'اكتب إيميل صحيح (Gmail)';
    } else if (seats < 1 || seats > 10) {
        error = 'عدد التذاكر من 1 إلى 10';
    }

    document.getElementById('error').textContent = error;
    if (error) e.preventDefault();
};
