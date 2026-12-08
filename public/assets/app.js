import { text } from './text.js';

const byId = id => document.getElementById(id);
const periodsNav = byId('periods');
const scoreboard = byId('scoreboard');
const pagination = byId('pagination');
const status = byId('view-status');
const formatNumber = new Intl.NumberFormat(text.locale).format;

let periods;
let request;
let refreshTimer;
let paginationKey;

async function getJson(url, signal) {
    const response = await fetch(url, { signal });
    if (response.ok) return response.json();
    const body = await response.json().catch(() => null);
    throw Object.assign(new Error(body?.error ?? status.dataset.unavailable), { status: response.status });
}

function showStatus(message, error = false) {
    status.textContent = message;
    status.hidden = !message;
    status.toggleAttribute('data-error', error);
}

function viewLink(label, periodId, page = 1, className = '') {
    const params = new URLSearchParams({ period_id: periodId });
    if (page > 1) params.set('page', page);
    const link = document.createElement('a');
    link.href = '?' + params;
    link.textContent = label;
    link.dataset.periodId = periodId;
    if (className) link.className = className;
    return link;
}

function renderPagination(periodId, page, totalPages) {
    const key = [periodId, page, totalPages].join('/');
    if (key === paginationKey) return;
    paginationKey = key;
    pagination.hidden = totalPages < 2;
    const focused = pagination.contains(document.activeElement);
    const links = [];
    if (page > 1) links.push(viewLink(text.previousPageSymbol, periodId, page - 1, 'page-arrow'));

    const pages = new Set([1, page - 1, page, page + 1, totalPages]);
    let previous = 0;
    for (const number of pages) {
        if (number < 1 || number > totalPages) continue;
        if (number - previous > 1) {
            const gap = document.createElement('span');
            gap.textContent = text.pageGap;
            links.push(gap);
        }
        const link = viewLink(formatNumber(number), periodId, number);
        if (number === page) link.setAttribute('aria-current', 'page');
        links.push(link);
        previous = number;
    }
    if (page < totalPages) links.push(viewLink(text.nextPageSymbol, periodId, page + 1, 'page-arrow'));
    pagination.replaceChildren(...links);
    if (focused) pagination.querySelector('[aria-current]')?.focus({ preventScroll: true });
}

function renderBoard(periodId, { items, my_rank: personal, pagination: pageInfo }) {
    const rankRows = byId('rank-rows');
    const template = byId('rank-row-template').content.firstElementChild;
    rankRows.replaceChildren(...items.map(item => {
        const row = template.cloneNode(true);
        row.dataset.rank = item.rank;
        row.querySelector('[data-rank-number]').textContent = text.rankNumber(formatNumber(item.rank));
        row.querySelector('[data-display-name]').textContent = item.display_name;
        row.querySelector('[data-points]').textContent = formatNumber(item.points);
        return row;
    }));
    rankRows.hidden = items.length === 0;
    rankRows.toggleAttribute('data-two-columns', items.length > 1);
    rankRows.style.setProperty('--rank-rows', Math.ceil(items.length / 2));
    byId('empty-board').hidden = items.length > 0;

    byId('personal-summary').hidden = !personal;
    byId('personal-empty').hidden = Boolean(personal);
    if (personal) {
        byId('personal-rank').textContent = text.rankNumber(formatNumber(personal.rank));
        byId('personal-name').textContent = personal.display_name;
        byId('personal-points').textContent = formatNumber(personal.points);
    }
    scoreboard.hidden = false;
    renderPagination(periodId, pageInfo.page, pageInfo.total_pages);
}

async function loadView() {
    request?.abort();
    request = new AbortController();
    const { signal } = request;
    clearTimeout(refreshTimer);
    const url = new URLSearchParams(location.search);
    if (scoreboard.hidden) showStatus(text.loading);

    try {
        if (!periods) {
            const data = await getJson('api/periods.php', signal);
            if (signal.aborted) return;
            periods = data;
            periodsNav.replaceChildren(...periods.periods.map(period => viewLink(period.label, period.id)));
            periodsNav.hidden = periods.periods.length === 0;
        }
        const periodId = url.get('period_id') ?? periods.default_period_id;
        if (periodId === null) {
            showStatus(text.noPeriods);
            return;
        }
        const params = new URLSearchParams({ period_id: periodId, page: url.get('page') ?? '1' });
        const board = await getJson('api/leaderboard.php?' + params, signal);
        if (signal.aborted) return;

        for (const link of periodsNav.children) {
            link.setAttribute('aria-current', String(Number(link.dataset.periodId) === Number(periodId)));
        }
        renderBoard(periodId, board);
        showStatus('');
    } catch (error) {
        if (signal.aborted) return;
        if (error.status === 400 || error.status === 404) scoreboard.hidden = true;
        showStatus(error.status ? error.message : status.dataset.unavailable, true);
    } finally {
        if (!signal.aborted && !scoreboard.hidden) {
            refreshTimer = setTimeout(loadView, 15_000);
        }
    }
}

document.addEventListener('click', event => {
    const link = event.target.closest('a[data-period-id]');
    if (!link || event.defaultPrevented || event.button !== 0
        || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
        return;
    }
    event.preventDefault();
    if (link.href === location.href) return;
    history.pushState(null, '', link.href);
    loadView();
});

window.addEventListener('popstate', loadView);
loadView();
