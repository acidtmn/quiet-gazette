(function () {
    'use strict';

    const panel = document.querySelector('[data-search-panel]');

    if (!panel || !window.tlLiveSearchData) {
        return;
    }

    const input = panel.querySelector('[data-live-search-input]');
    const results = panel.querySelector('[data-live-search-results]');
    let requestController = null;
    let debounceTimer = null;
    let generation = 0;

    if (!input || !results) {
        return;
    }

    /* Статусы сообщаются текстом, чтобы поиск оставался понятным без визуальных подсказок. */
    const showStatus = function (message) {
        results.replaceChildren();
        const status = document.createElement('p');
        status.className = 'nbs-live-search-status';
        status.textContent = message;
        results.append(status);
    };

    /* Результаты создаются DOM-методами, поэтому заголовки записей не могут внедрить HTML. */
    const renderItems = function (items) {
        if (!Array.isArray(items)) throw new Error('Invalid search response');
        results.replaceChildren();

        if (!items.length) {
            showStatus(window.tlLiveSearchData.emptyLabel);
            return;
        }

        const list = document.createElement('ul');
        list.className = 'nbs-live-search-list';

        items.forEach(function (item) {
            const destination = new URL(item.url, window.location.href);
            if (!['http:', 'https:'].includes(destination.protocol)) return;
            const listItem = document.createElement('li');
            const link = document.createElement('a');
            const type = document.createElement('span');

            link.href = destination.href;
            link.textContent = item.title;
            type.textContent = item.subtype === 'page'
                ? window.tlLiveSearchData.pageLabel
                : window.tlLiveSearchData.postLabel;
            listItem.append(link, type);
            list.append(listItem);
        });

        results.append(list);
    };

    /* Предыдущий HTTP-запрос отменяется, чтобы запоздавший ответ не заменил более свежую выдачу. */
    const search = async function (query, version) {
        if (requestController) {
            requestController.abort();
        }

        requestController = new AbortController();
        showStatus(window.tlLiveSearchData.loadingLabel);

        try {
            const url = new URL(window.tlLiveSearchData.endpoint);
            url.searchParams.set('search', query);
            url.searchParams.set('per_page', '6');
            url.searchParams.set('subtype', 'post,page');

            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: requestController.signal,
            });

            if (!response.ok) {
                throw new Error('Live search request failed');
            }

            const items = await response.json();
            if (version === generation) renderItems(items);
        } catch (error) {
            if (error.name !== 'AbortError' && version === generation) {
                showStatus(window.tlLiveSearchData.errorLabel);
            }
        }
    };

    /* Небольшая задержка сокращает количество запросов при быстром наборе текста. */
    input.addEventListener('input', function () {
        const query = input.value.trim();
        const version = ++generation;
        window.clearTimeout(debounceTimer);
        if (requestController) requestController.abort();

        if (query.length < 2) {
            results.replaceChildren();
            return;
        }

        debounceTimer = window.setTimeout(function () {
            search(query, version);
        }, 240);
    });
    panel.addEventListener('tl:dialog-close', function () {
        generation++;
        window.clearTimeout(debounceTimer);
        if (requestController) requestController.abort();
        results.replaceChildren();
    });
}());
