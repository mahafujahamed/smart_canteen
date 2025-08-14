// Validate quantity
document.addEventListener('DOMContentLoaded',()=>{
    const forms=document.querySelectorAll('.food-item form');
    forms.forEach(form=>{
        form.addEventListener('submit',e=>{
            const qty=form.querySelector('input[name="quantity"]').value;
            if(qty<1){alert('Quantity must be at least 1');e.preventDefault();}
        });
    });
});
