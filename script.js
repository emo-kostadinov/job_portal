// Функция за поздравление според часа 
document.addEventListener('DOMContentLoaded', () => {
    console.log("Сайтът е зареден успешно!");
});

// Валидация на контактната форма
function validateForm() {
    let x = document.forms["contactForm"]["email"].value;
    if (x == "") {
        alert("Имейлът трябва да бъде попълнен!");
        return false;
    }
}