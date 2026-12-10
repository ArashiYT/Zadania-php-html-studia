
// @ts-check

/** @typedef { { name: string, file: string | null, url: string | null }} Item */
/** @typedef { { lab: string, tasks: Item[] } } FetchItem */
/** @typedef { { type: 'success', data: FetchItem[] } | { type: 'error', message: string } } FetchResult */

import { shortenString, tryCatch } from '../globals.js';

// DocumentList class to manage the list of documents and the preview iframe
class DocumentList {
    /** @type {HTMLDivElement} */
    _listElement;

    /** @type {HTMLIFrameElement} */
    _previewElement;

    /** @type {HTMLAnchorElement} */
    _goButton;

    /** 
     * @param {HTMLIFrameElement | null} previewElement 
     * @param {HTMLDivElement | null} listElement 
     * @param {HTMLAnchorElement | null} goButton 
     * */
    constructor(previewElement, listElement, goButton) {
        if(!previewElement || !listElement || !goButton) throw new Error('Required elements not found in the DOM');

        this._previewElement = previewElement;
        this._listElement = listElement;
        this._goButton = goButton;
    }

    /** 
     * @param {string} lab
     * @param {Item[]} items
     * */
    _createListItem(lab, items) {
        const details = document.createElement('details');
        
        const summary = document.createElement('summary');
        summary.textContent = lab;
        details.appendChild(summary);

        const ol = document.createElement('ol');
        items.forEach(item => {
            const subLi = document.createElement('li');
            subLi.textContent = shortenString(item.name + ' -> ' + (item.file || ''), 30);

            subLi.addEventListener('click', () => this._handleListItemClick(subLi, item.url || ''));
            ol.appendChild(subLi);
        });

        details.appendChild(ol);

         this._listElement.appendChild(details);
    }

    /** 
     * @param {string} url 
     * @param {HTMLLIElement} li 
     * @returns {void}
     * */
    _handleListItemClick(li, url) {
        const activeLi = this._listElement.querySelector('li.active');

        if(activeLi) activeLi.classList.remove('active'); 
        li.classList.add('active');

        this._previewElement.src = url;
        this._goButton.href = url
        
    }

    /** @param {FetchItem[]} items */
    _populateList(items) {
        this._listElement.innerHTML = '';
        items.forEach(item => {
            this._createListItem(item.lab, item.tasks);
        });
    }

    /** @returns {Promise<FetchResult>} */
    _fetchData() {
        return tryCatch(async () => {
            const response = await fetch('../api.php');
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            return await response.json();
        });
    }

    /** 
     * @param {FetchResult} result  - result from the fetch operation
     * @returns {result is {type: 'error', message: string}} - type guard to check if the result is an error
     * */
    _checkError(result) {
        if(result.type === 'error') {
            this._listElement.innerHTML = `<li>Error: ${result.message}</li>`;
            return true;
        }
        return false;
    }


    // Load the data and populate the list
    load() {
        this._fetchData().then(result => {
            if (!this._checkError(result)) {
                this._populateList(result.data);
                
                const firstItem = this._listElement.querySelector('li');
                if (firstItem) firstItem.click();
            }

        });
    }
}

/** @type {HTMLDivElement | null} */
const list = document.querySelector('#list');

/** @type {HTMLIFrameElement | null} */
const preview = document.querySelector('#preview');

/** @type {HTMLAnchorElement | null} */
const goButton = document.querySelector('#go');

const documentList = Object.freeze(
    new DocumentList(preview, list, goButton)
);

documentList.load();