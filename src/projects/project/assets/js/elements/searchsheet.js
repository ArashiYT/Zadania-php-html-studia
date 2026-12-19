const tags = document.querySelector('#tags')

async function LoadTags() {
    const data = await fetch('php/backend/tags.php')
    const json = await data.json().catch((e) => ({ "error": e }))

    if("error" in json) {
        return;
    }

    if(json.tags.length === 0) {
        tags.innerHTML = "<div class='tags-none poppins-regular'>No Tags</div>"
        return
    }

    const response = json.tags.reduce((total, item) => {
        const tempate = tags.dataset.template
        return total + tempate.replace('{val}', item).replace('{name}', item.charAt(0).toUpperCase() + item.slice(1).toLowerCase())
    }, '')

    tags.innerHTML = response;
}

LoadTags()