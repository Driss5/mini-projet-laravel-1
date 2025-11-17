
let btn = document.getElementById('btn-add');
let container = document.querySelector('.add-voyage-container');

btn.addEventListener('click', function() {
    container.classList.toggle('active');
});