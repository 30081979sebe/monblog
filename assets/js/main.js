document.addEventListener("DOMContentLoaded", function () {
    // ===============================
    // Gestion du menu utilisateur
    // ===============================
    const userIcon = document.getElementById("userIcon");
    const userMenu = document.getElementById("userMenu");

    if (userIcon && userMenu) {
        userIcon.addEventListener("click", function () {
            userMenu.classList.toggle("d-block");
        });

        document.addEventListener("click", function (event) {
            if (!userIcon.contains(event.target)) {
                userMenu.classList.remove("d-block");
            }
        });
    }

    // ===============================
    // Chargement dynamique des articles (page d'accueil)
    // ===============================
    const container = document.getElementById("articles-container");
    const loadMoreButton = document.getElementById("load-more");

    if (container && loadMoreButton) {
        let currentPage = 1;

        /**
         * Charge les articles depuis l'API JSON et les ajoute à la page
         * @param {number} page - Numéro de la page à charger
         */
        function loadArticles(page = 1) {
            fetch(`/index.php/blog/get_articles?page=${page}`)
                .then(response => response.json())
                .then(articles => {
                    articles.forEach(article => {
                        const articleHTML = `
                            <div class="col-lg-4 col-md-6 mb-4">
                                <article class="card post h-100" data-tags="${article.categorie.toLowerCase()}">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="badge quantum">${article.categorie}</span>
                                            <small class="text-muted"><i class="bi bi-calendar"> ${new Date(article.date_creation).toLocaleDateString()}</i></small>
                                        </div>
                                        <h2 class="post-title h4">${article.titre}</h2>
                                        <p class="post-excerpt">Auteur: <i class="bi bi-person-circle"> ${article.auteur}</i></p>
                                        <a href="/index.php/blog/article/${article.id}" class="btn btn-outline-cyan post-read-more">Explorer →</a>
                                    </div>
                                </article>
                            </div>`;
                        container.insertAdjacentHTML('beforeend', articleHTML);
                    });
                })
                .catch(error => console.error("Erreur:", error));
        }

        loadArticles(currentPage);

        loadMoreButton.addEventListener("click", () => {
            currentPage++;
            loadArticles(currentPage);
        });
    }

    // ===============================
    // Chargement dynamique des catégories avec preview (page catégories)
    // ===============================
    $(document).ready(function () {
        const baseUrl = window.location.origin;
        const fallbackImg = `https://placehold.co/640x360/png`;

        /**
         * Génère le HTML d'une slide pour un article dans le carrousel
         * @param {Object} article
         * @returns {string}
         */
        function renderPreviewSlide(article) {
            return `
                <div class="carousel-slide">
                    <h5 class="text-light">${article.titre}</h5>
                    <p class="category-description small mb-2">${article.excerpt}</p>
                    <div class="d-flex justify-content-end align-items-center gap-3 mt-3 text-muted">
                        <small class="text-info"><i class="bi bi-eye me-1"></i> ${article.views}</small>
                        <small class="text-danger"><i class="bi bi-heart-fill me-1"></i> ${article.likes}</small>
                        <small class="text-secondary"><i class="bi bi-chat-left-text me-1"></i> ${article.comments}</small>
                    </div>
                </div>`;
        }

        /**
         * Affiche le carrousel de preview dans la boîte de prévisualisation
         * @param {jQuery} previewBox
         * @param {Array} articles
         */
        function showCarousel(previewBox, articles) {
            if (articles.length === 0) {
                previewBox.html("Aucun article à afficher");
                return;
            }

            let index = 0;

            const render = () => {
                previewBox.find(".carousel-content").html(renderPreviewSlide(articles[index]));
            };

            const carouselHTML = `
                <div class="carousel-controls d-flex justify-content-between align-items-center">
                    <i class="bi bi-chevron-left text-light carousel-arrow" style="cursor:pointer;"></i>
                    <div class="carousel-content flex-grow-1 px-3">${renderPreviewSlide(articles[0])}</div>
                    <i class="bi bi-chevron-right text-light carousel-arrow" style="cursor:pointer;"></i>
                </div>`;

            previewBox.html(carouselHTML);

            const leftArrow = previewBox.find(".bi-chevron-left");
            const rightArrow = previewBox.find(".bi-chevron-right");

            leftArrow.on("click", () => {
                index = (index - 1 + articles.length) % articles.length;
                render();
            });

            rightArrow.on("click", () => {
                index = (index + 1) % articles.length;
                render();
            });

            previewBox.off("click").on("click", () => {
                window.location.href = `${baseUrl}/index.php/blog/article/${articles[index].id}`;
            });
        }

        /**
         * Charge toutes les catégories et construit les cartes + preview carrousel
         */
        function chargerCategories() {
            $.getJSON(`${baseUrl}/index.php/categories/json`, function (categories) {
                const container = $("#categories-grid");
                const inputFilter = $("#category-filter");
                const emptyState = $("#empty-state");

                container.empty();
                if (categories.length === 0) {
                    emptyState.show();
                    return;
                }
                emptyState.hide();

                categories.forEach(cat => {
                    const card = $(`
                        <div class="col-12 category-card d-flex align-items-center gap-3 mb-4" data-nom="${cat.nom.toLowerCase()}">
                            <img src="${fallbackImg}" alt="${cat.nom}" class="rounded" style="width:220px;height:auto;object-fit:cover;">
                            <div class="flex-grow-1 position-relative">
                                <h5 class="post-title mb-1">${cat.nom}</h5>
                                <p class="category-description mb-2">${cat.description}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-info text-dark px-3 py-2">${cat.article_count} ARTICLE${cat.article_count > 1 ? 'S' : ''}</span>
                                    <i class="bi bi-chevron-right text-light"></i>
                                </div>
                                <div class="article-preview bg-dark bg-opacity-75 backdrop-blur position-absolute p-3 rounded shadow-lg" style="display:none; z-index:999; width: 400px; top:0; left:100%; margin-left:10px;"></div>
                            </div>
                        </div>`);

                    card.find(".flex-grow-1").hover(function () {
                        const previewBox = $(this).find(".article-preview");
                        previewBox.html("Chargement...").fadeIn(150);

                        $.getJSON(`${baseUrl}/index.php/blog/all_articles_by_category/${cat.id}`, function (articles) {
                            showCarousel(previewBox, articles);
                        });
                    }, function () {
                        $(this).find(".article-preview").fadeOut(150);
                    });

                    container.append(card);
                });

                inputFilter.on("input", function () {
                    const search = $(this).val().toLowerCase();
                    let visibleCount = 0;
                    $(".category-card").each(function () {
                        const match = $(this).data("nom").includes(search);
                        $(this).toggle(match);
                        if (match) visibleCount++;
                    });
                    emptyState.toggle(visibleCount === 0);
                });
            });
        }

        chargerCategories();

        // ===============================
        // Gestion du formulaire de création d'article (create_article.twig)
        // ===============================

        // Upload image AJAX
        $('#cover_image').on('change', function () {
            const file = this.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append("image", file);

            $.ajax({
                url: base_url + "/index.php/imageupload/upload",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if (response.success) {
                        $('#cover_preview').attr('src', response.url).fadeIn();
                        $('<input>').attr({
                            type: 'hidden',
                            name: 'cover_image',
                            value: response.url
                        }).appendTo('#article-form');
                    } else {
                        alert("Erreur upload: " + response.error);
                    }
                },
                error: function () {
                    alert("Upload impossible.");
                }
            });
        });

        // Récupération des catégories
        $.getJSON(base_url + "/index.php/blog/get_categories", function (categories) {
            const select = $('#categorie_id').empty();
            select.append('<option value="">Choisir une catégorie</option>');
            categories.forEach(cat => {
                select.append(`<option value="${cat.id}">${cat.nom}</option>`);
            });
        });

        // Initialisation de Quill.js
        const quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'font': [] }, { 'size': [] }],
                    ['bold', 'italic', 'underline'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['link', 'image', 'emoji'],
                    ['clean']
                ]
            }
        });

        // Remplir le champ caché avant envoi du formulaire
        $('#article-form').on('submit', function () {
            $('#content').val(quill.root.innerHTML);
        });
    });
});
