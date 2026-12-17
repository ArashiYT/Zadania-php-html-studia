const content = document.querySelector('#menu-content')
const button = document.querySelector('button#menu-button')
const close = button.querySelector('span#close')
const open = button.querySelector('span#open')

button.addEventListener('click', () => {
    if(content.classList.contains('open')) {
        close.classList.remove('show')
        open.classList.add('show')
        content.classList.remove('open')
        return
    }

    close.classList.add('show')
    open.classList.remove('show')
    content.classList.add('open')
})


