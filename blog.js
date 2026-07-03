document.addEventListener('DOMContentLoaded', function () {
    const readMoreButton = document.querySelectorAll('.read-more-button');
    const readLessButton = document.querySelectorAll('.read-less-button');
    const fullBlogContent = document.querySelectorAll('.full-blog-content');

    readMoreButton.forEach((button, index) => {
        button.addEventListener('click', () => {
            fullBlogContent[index].style.display = 'block';
            readMoreButton[index].style.display = 'none';
            readLessButton[index].style.display = 'inline';
        });
    });

    readLessButton.forEach((button, index) => {
        button.addEventListener('click', () => {
            fullBlogContent[index].style.display = 'none';
            readLessButton[index].style.display = 'none';
            readMoreButton[index].style.display = 'inline';
        });
    });
});
