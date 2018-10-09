(function () {
    'use strict';

    function getContainer() {
        return document.getElementById('commentSection');
    }

    function getGuideId() {
        var container = getContainer();
        return container ? container.getAttribute('data-guide-id') : '';
    }

    function renderReviews(reviews) {
        var container = getContainer();
        if (!container) {
            return;
        }
        container.innerHTML = '';
        if (reviews === 'No reviews yet!' || !Array.isArray(reviews) || reviews.length === 0) {
            var empty = document.createElement('h4');
            empty.className = 'review-empty';
            var italic = document.createElement('i');
            italic.textContent = 'No reviews yet!';
            empty.appendChild(italic);
            container.appendChild(empty);
            return;
        }
        reviews.forEach(function (review) {
            if (!review || !review.comment) {
                return;
            }
            var blockquote = document.createElement('blockquote');
            blockquote.className = 'review-item';
            var text = document.createElement('p');
            text.textContent = review.comment;
            var cite = document.createElement('cite');
            var author = document.createElement('b');
            author.textContent = review.author || 'Tourist';
            cite.appendChild(author);
            var meta = document.createElement('p');
            meta.className = 'review-meta';
            meta.textContent = 'Tour #' + (review.tourId || '-') + ' \u00b7 Tour date: ' + (review.tourDate || '-');
            cite.appendChild(meta);
            blockquote.appendChild(text);
            blockquote.appendChild(cite);
            container.appendChild(blockquote);
        });
    }

    function parseResponse(xhr) {
        try {
            return JSON.parse(xhr.responseText);
        } catch (e) {
            return null;
        }
    }

    function handleResponse(xhr) {
        var data = parseResponse(xhr);
        if (data && data.error) {
            renderReviews([]);
            return false;
        }
        renderReviews(data && data.reviews ? data.reviews : data);
        return true;
    }

    function loadReviews() {
        if (!getContainer()) {
            return;
        }
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'getReviews.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.onload = function () {
            handleResponse(xhr);
        };
        xhr.send('command=' + encodeURIComponent(getGuideId()));
    }

    function submitReview() {
        var container = getContainer();
        var textarea = document.getElementById('comment');
        if (!container || !textarea) {
            return;
        }
        var body = 'command=' + encodeURIComponent(getGuideId())
            + '&tournum=' + encodeURIComponent(container.getAttribute('data-tour-id'))
            + '&comment=' + encodeURIComponent(textarea.value);
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'getReviews.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.onload = function () {
            handleResponse(xhr);
        };
        xhr.send(body);
    }

    function init() {
        var container = getContainer();
        if (!container) {
            return;
        }
        var button = document.getElementById('submitReview');
        if (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                submitReview();
            });
        }
        loadReviews();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
