// لتفعيل التنقل بين التابات
const tabs = document.querySelectorAll('.tab');

tabs.forEach(tab => {
    tab.addEventListener('click', function() {
        tabs.forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        // هنا ممكن مستقبلاً تعمل فلترة حسب الفئة المختارة
    });
});
