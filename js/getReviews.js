(function () {
    'use strict';

    function getContainer() {
        return document.getElementById('commentSection');
    }

    function getGuideId() {
        var container = getContainer();
        return container ? container.getAttribute('data-guide-id') : '';
    }

    function setStatus(message, isError) {
        var container = getContainer();
        if (!container) {
            return;
        }
        var status = document.getElementById('reviewStatus');
        if (!message) {
            if (status) {
                status.textContent = '';
            }
            return;
        }
        if (!status) {
            status = document.createElement('p');
            status.id = 'reviewStatus';
            status.setAttribute('role', 'status');
            container.parentNode.insertBefore(status, container);
        }
        status.className = isError ? 'error' : 'form-hint';
        status.textContent = message;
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
        if (xhr.status < 200 || xhr.status >= 300 || data === null || data.error) {
            setStatus((data && data.error) || 'Something went wrong. Please try again later.', true);
            return false;
        }
        setStatus('', false);
        renderReviews(data && data.reviews ? data.reviews : data);
        return true;
    }

    function loadReviews() {
        if (!getContainer()) {
            return;
        }
        setStatus('Loading reviews...', false);
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'getReviews.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.onload = function () {
            handleResponse(xhr);
        };
        xhr.onerror = function () {
            setStatus('Reviews could not be loaded right now. Please try again later.', true);
        };
        xhr.send('command=' + encodeURIComponent(getGuideId()));
    }

    function submitReview() {
        var container = getContainer();
        var textarea = document.getElementById('comment');
        if (!container || !textarea) {
            return;
        }
        var comment = textarea.value.trim();
        if (comment === '') {
            setStatus('Please write a short review before posting.', true);
            textarea.focus();
            return;
        }
        if (comment.length > 1000) {
            setStatus('Your review must be 1000 characters or fewer.', true);
            textarea.focus();
            return;
        }
        var body = 'command=' + encodeURIComponent(getGuideId())
            + '&tournum=' + encodeURIComponent(container.getAttribute('data-tour-id'))
            + '&comment=' + encodeURIComponent(comment);
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'getReviews.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.onload = function () {
            if (handleResponse(xhr)) {
                textarea.value = '';
                setStatus('Thanks! Your review has been posted.', false);
            }
        };
        xhr.onerror = function () {
            setStatus('Your review could not be posted right now. Please try again.', true);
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
