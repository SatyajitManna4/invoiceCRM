const fieldContainer = document.getElementById('fieldContainer');

const addButton = document.getElementById('addButton');

addButton.addEventListener("click", () => {

    const wrapper = document.createElement("div");
    wrapper.classList.add("field-wrapper");

    const newInput = document.createElement("input");
    newInput.type = 'text';

    const removeButton = document.createElement("button");
    newInput.innerText = 'Remove';
    removeButton.classList.add("removeButton");

    wrapper.appendChild(newInput);
    wrapper.appendChild(removeButton);

    fieldContainer.appendChild(wrapper);

    removeButton.addEventListener("click", () => {
        fieldContainer.removeChild(wrapper);
    })

})



document.querySelectorAll(".removeButton").forEach((button) => {

    button.addEventListener("click", (e) => {
        const wrapper = e.target.parentElement;
        fieldContainer.removeChild(wrapper);
    })
})