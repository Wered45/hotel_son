$(document).ready(function(){
    $('#validationCustomPhone').inputmask({"mask": "+7(999)999-99-99"});
});

const categoryLinks = document.querySelectorAll('.dropdown-item');
const applyBtn = document.querySelector('.btn-click-filter');
const resetBtn = document.querySelector('.btn-danger');

const currentUrl = new URL(window.location.href);


categoryLinks.forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault(); // Предотвращаем переход по ссылке
        
        // Убираем активный класс у всех ссылок
        categoryLinks.forEach(l => l.classList.remove('active'));
        
        // Добавляем активный класс текущей ссылке
        link.classList.add('active');
    });
});

applyBtn.addEventListener('click', () => {
    console.log(1);
    // Находим активную категорию
    const activeCategory = document.querySelector('.dropdown-item.active');
    
    if (activeCategory) {
        // Получаем значение категории из href
        const categoryHref = activeCategory.getAttribute('href');
        const urlParams = new URLSearchParams(categoryHref.split('?')[1]);
        const category = urlParams.get('category');
        
        // Обновляем URL и перезагружаем страницу с фильтром
        currentUrl.searchParams.set('category', category);
        window.location.href = currentUrl.toString();
    }
});



const btn_clear = document.querySelector('.btn-clear');
btn_clear.addEventListener('click', () => {
     window.location.href = '/';
})