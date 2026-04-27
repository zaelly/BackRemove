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

    //tras area editavel de transparencia 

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

    // login e cadastro
    const divRegister = document.querySelector("#register")
    const divLogin = document.querySelector("#login")

    const toggleRegister = document.querySelector("#toggleRegister")
    const toggleLogin = document.querySelector("#toggleLogin")

    toggleRegister.addEventListener("click", function(){
            toggleRegister.classList.remove('bg-white/20')
            toggleLogin.classList.add('bg-white/20')

            divRegister.classList.remove('hidden')
            divLogin.classList.add('hidden')
    })

    toggleLogin.addEventListener("click", function(){
        toggleRegister.classList.add('bg-white/20')
        toggleLogin.classList.remove('bg-white/20')

        divRegister.classList.add('hidden')
        divLogin.classList.remove('hidden')
    
    })


    async function fetchData() {
        try{
            const pegaImagem = await fetch('UploadsController/upload.php')
            .then(response => response.json())
            .then(data => {
                console.log(data)
                const imageContainer = document.getElementById('result-img');
                imageContainer.src = data.imageUrl;
            })
        }catch(error){
            console.error('Erro ao buscar dados:', error)
        }
    }

    fetchData()
});
