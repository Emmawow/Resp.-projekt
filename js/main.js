/**
 * Detta sätt att kommentera ut är JSDoc, och måste användas i alla js moduler!!
 * Blocken hamnar precis ovanför modulen den förklarar
 */
const actions = {
    'submit-form'(form){
        const statusTarget = form.querySelector('[data-js-target="form-message"]');
        if (statusTarget)
            {statusTarget.textContent = 'Skickar intresseanmälan...';}
    }
};

document.addEventListener('submit', (event)=>{
    const form = event.target.closest('form[data-js-action]');
    if (!form) return;

    const actionName = form.dataset.jsAction;
    if (typeof actions[actionName] === 'function')
        {actions[actionName](form);}
});
