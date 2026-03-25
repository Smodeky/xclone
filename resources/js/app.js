import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const refreshTweetCard = async (tweetId) => {
    const response = await fetch(`/tweets/${tweetId}/card`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
    });

    if (!response.ok) {
        throw new Error('Failed to refresh tweet card');
    }

    const data = await response.json();
    const currentCard = document.getElementById(`tweet-${tweetId}`);

    if (currentCard && data.html) {
        currentCard.outerHTML = data.html;
    }
};

const submitAsyncForm = async (form, options = {}) => {
    const tweetId = form.dataset.tweetId;
    const scrollY = window.scrollY;

    const formData = new FormData(form);

    const errorBox = form.querySelector('.js-form-error');
    if (errorBox) {
        errorBox.textContent = '';
        errorBox.classList.add('hidden');
    }

    const response = await fetch(form.action, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
        body: formData,
    });

    if (!response.ok) {
        if (response.status === 422) {
            const data = await response.json();

            const firstError =
                data?.errors
                    ? Object.values(data.errors).flat()[0]
                    : 'Validation error';

            if (errorBox) {
                errorBox.textContent = firstError;
                errorBox.classList.remove('hidden');
            }

            return;
        }

        throw new Error('Request failed');
    }

    if (options.deleteTweet) {
        const card = document.getElementById(`tweet-${tweetId}`);
        if (card) {
            card.remove();
        }
        window.scrollTo({ top: scrollY });
        return;
    }

    if (tweetId) {
        await refreshTweetCard(tweetId);
    }

    window.scrollTo({ top: scrollY });
};

document.addEventListener('submit', async (event) => {
    const asyncForm = event.target.closest('[data-async-form]');
    const deleteTweetForm = event.target.closest('[data-async-delete-tweet]');

    if (!asyncForm && !deleteTweetForm) {
        return;
    }

    event.preventDefault();

    try {
        if (deleteTweetForm) {
            await submitAsyncForm(deleteTweetForm, { deleteTweet: true });
            return;
        }

        await submitAsyncForm(asyncForm);
    } catch (error) {
        console.error(error);
    }
});

const refreshOpenComments = async () => {
    const openCommentBlocks = document.querySelectorAll('.js-comments-details[open]');

    for (const block of openCommentBlocks) {
        const tweetId = block.dataset.tweetId;
        if (!tweetId) continue;

        try {
            const response = await fetch(`/tweets/${tweetId}/comments`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) continue;

            const data = await response.json();

            const list = block.querySelector('.js-comments-list');
            const count = block.querySelector('.js-comments-count');

            if (list && typeof data.html === 'string') {
                list.innerHTML = data.html;
            }

            if (count && typeof data.count !== 'undefined') {
                count.textContent = `Comments (${data.count})`;
            }
        } catch (error) {
            console.error('Failed to refresh comments', error);
        }
    }
};

setInterval(refreshOpenComments, 4000);