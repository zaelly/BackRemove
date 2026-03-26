window.addEventListener('DOMContentLoaded', () => {
    const menu = document.getElementById('mobile-menu');
    const toggleHamb = document.getElementById('toggleH');
    const toggleX = document.getElementById('toggleX');

    const toggleMenu = () => {
        const isHidden = menu.classList.contains('hidden');
        if (isHidden) {
            menu.classList.remove('hidden');
            menu.classList.add('flex');
            
            toggleHamb.classList.add('hidden');
            toggleX.classList.remove('hidden');
        } else {
            menu.classList.add('hidden');
            menu.classList.remove('flex');

            toggleX.classList.add('hidden');
            toggleHamb.classList.remove('hidden');
        }
    }

    if(toggleHamb && toggleX){
        toggleHamb.onclick = toggleMenu;
        toggleX.onclick = toggleMenu;
    }

    const modify = document.getElementById("modify")
    const optionModify = document.getElementById("optionModify")
    const modifyImg = document.getElementById("modifyImg")

        modify.addEventListener("click", function(){
        const hide = optionModify.classList.contains('hidden');

        console.log('teste')
        if (hide) {
            modifyImg.classList.add('hidden');
            modifyImg.classList.remove('flex');

            optionModify.classList.remove('hidden');
            optionModify.classList.add('flex');

        }else {
            optionModify.classList.add('hidden');
            optionModify.classList.remove('flex');
            
            modifyImg.classList.remove('hidden');
            modifyImg.classList.add('flex');
        }
    })

});
