const filterButtons = document.querySelectorAll('.tag-filter');
const articleItems = document.querySelectorAll('.article-item');

const filterArtigitcles = tag => {
  articleItems.forEach(item => {
    const tags = JSON.parse(item.dataset.tags);

    item.classList.toggle('d-none', tag !== '' && !tags.includes(tag));
  });

  filterButtons.forEach(button => {
    const isActive = button.dataset.tag === tag;

    button.classList.toggle('btn-primary', isActive);
    button.classList.toggle('btn-secondary', !isActive);
    button.setAttribute('aria-pressed', isActive);
  });
};

filterButtons.forEach(button => button.addEventListener('click', () => filterArticles(button.dataset.tag)));