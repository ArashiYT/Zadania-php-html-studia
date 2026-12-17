<?php 
    //Pobieranie danych z 'bazy'

    define('APP_INIT', true); 
    require_once('menu-details.php');
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Labolatorium 8 | Michał Książek 104566</title>
    
    <!-- Przypisanie dzialania kodu z php do js -->
    <script>
        const menu = {<?php foreach(MENU as $key => $value) echo "'$key':'$value',"; ?>}; 

        /**
         * @param {any} item
         * @param {Element} container
         */
        function createTD(item, container) {
            const td = document.createElement('td')
            td.textContent = item.toString();
            container.appendChild(td)
        }

        /**
         * @param {any} item
         * @param {Element} container
         */
        function createOption(item, container) {
            const option = document.createElement('option')
            option.textContent = item.toString();
            container.appendChild(option)
        }
    </script>
   

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f0f0;  
        }

        .container {
            display: grid;
            gap:20px
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        td, th {
            border: 1px solid #000;
            width: 100px;
            padding: 5px;
            text-align: center;
        }

        .input {
            width: 100%;
            height: 30px;
            position: relative;
        }

        .input label {
            display: block;
            margin-bottom: 5px;
            position: absolute;
            z-index: 1;
            top: 50%;
            transform: translateY(-50%);
            left: 10px;
            transition: all 0.3s ease;
        }

        .input input {
            width: 100%;
            padding: 5px;
            position: absolute;
            margin-bottom: 10px;
            height: 100%;
            
        }

        .input input:focus-visible + label,
        .input input:valid + label {
            top: -10px;
            left: 5px;
            font-size: 12px;
            color: #333;
        }

        .form {
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            
        }

        .form form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .input-container {
           
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .products {
            padding: 10px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .products .product-item {
            display: grid;
            grid-template-columns: auto 1fr 1fr;
            gap: 10px;
        }

        #plus {
            width: 30px;
            height: 30px;
            font-size: 20px;
            cursor: pointer;
        }

        #option, #number {
            padding-left: 13px;
        }

        .product-item-input {
            border: none;
            outline: none;
            padding-left: 5px;
        }

        .product-item-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 2px;
        }

        .delete-button {
            padding: 2px;
        }

        #products-list {
            display: none;
            flex-direction: column;
            gap: 5px;
        }

        .submit {
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            font-size: large;
            border-radius: 5px;
            cursor: pointer;
        }

        .submit:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="menu">
            <table >
                <tr id="product">
                    <th>Produkt</th>
                </tr>
                <tr id="price">
                    <th>Cena</th>
                </tr>
            </table>
        </div>
        <div class="form">
            <form action="wynik.php" method="post" autocomplete="off">
                <h1>Formularz Rejestracyjny</h1>
                <div class='input-container'> 
                    <div class='input'>
                        <input type="text" name="imie" id="imie" required>
                        <label for="imie">Imie</label>
                    </div>
                    <div class='input'>
                        <input type="text" name="nazwisko" id="nazwisko" required>
                        <label for="nazwisko">Nazwisko</label>
                    </div>
                    <div class='input'>
                        <input type="email" name="email" id="email" required>
                        <label for="email">Email</label>
                    </div>
                </div>
                <fieldset class="products">
                    <div class="product-item">
                        <button type="button" id="plus">&plus;</button>
                        <select id="option">
                            <option value="" selected hidden>Wybierz produkt</option>
                        </select>
                        <input type="number" id="number" value="0" />
                    </div>

                    <div id="products-list"></div>
                </fieldset>
                <button type="submit" name="submit" class="submit" disabled>
                    Wyślij
                </button>
            </form>
        </div>
    </div>

    <!-- Zaladowanie danych -->
     <script>
        const productContainer = document.querySelector("#product")
        const priceContainer = document.querySelector("#price")
        const option = document.querySelector("#option")

        for(const [key, value] of Object.entries(menu)) {
            createTD(key, productContainer)
            createTD(value, priceContainer)
            createOption(key, option)
        }

        function checkProductItems() {
            const productItems = document.querySelectorAll(".product-item-input")
            const submitButton = document.querySelector(".submit")
            if(productItems.length > 0) {
                submitButton.disabled = false
            } else {
                submitButton.disabled = true
            }
        }
    </script>

    <!-- Obsluga dodawania produktow -->
    <script>
        const plusButton = document.querySelector("#plus")
        const productsList = document.querySelector("#products-list")
        const numberInput = document.querySelector("#number")
        const optionSelect = document.querySelector("#option")

        function createProductItem(selectedOption, quantity) {
            const productContainer = document.createElement("fieldset")
            productContainer.classList.add("product-item-container")

            // Widoczny, tylko do wyświetlania (bez name, więc się nie wyśle)
            const productItem = document.createElement("input")
            productItem.classList.add("product-item-input")
            productItem.type = "text"
            productItem.value = `${selectedOption}:${quantity}`
            productItem.disabled = true

            // Ukryty, to on idzie do PHP
            const hidden = document.createElement("input")
            hidden.type = "hidden"
            hidden.name = `products[${selectedOption}]`
            hidden.value = quantity
            
            // Dodawanie przycisku usuwania
            const deleteButton = document.createElement("button")
            deleteButton.classList.add("delete-button")
            deleteButton.type = "button"
            deleteButton.textContent = "Usuń"

            // Obsługa zdarzenia kliknięcia przycisku usuwania
            deleteButton.addEventListener("click", () => {
                productsList.removeChild(productContainer)
                checkProductItems()

                if (productsList.children.length === 0) {
                    productsList.style.display = "none"
                }
            })
            
            productContainer.appendChild(productItem)
            productContainer.appendChild(hidden)
            productContainer.appendChild(deleteButton)
            productsList.appendChild(productContainer)     
        }

        function checkItem(selectedOption) {
            const productItems = document.querySelectorAll(".product-item-input")
            for (const item of productItems) {
                const [itemName, itemQuantity] = item.value.split(":")
                if (itemName === selectedOption) {
                    return true
                }
            }
            return false
        }

        function changeItemQuantity(selectedOption, quantity) {
            const productItems = document.querySelectorAll(".product-item-input")
            for (const item of productItems) {
                const [itemName, itemQuantity] = item.value.split(":")
                if (itemName === selectedOption) {
                    const newQuantity = parseInt(itemQuantity) + quantity
                    item.value = `${itemName}:${newQuantity}`
                    return
                }
            }
        }

        function resetForm() {
            numberInput.value = 0
            optionSelect.value = ""
        }

        plusButton.addEventListener("click", () => {
            const selectedOption = optionSelect.value
            const quantity = parseInt(numberInput.value)

            if(!selectedOption) return alert("Wybierz produkt!")    
            if(quantity <= 0) return alert("Wprowadź ilość większą od 0!")

            if (selectedOption && quantity > 0) {
                if(checkItem(selectedOption)) {
                    changeItemQuantity(selectedOption, quantity)
                    checkProductItems()
                    resetForm()
                    return
                }

                createProductItem(selectedOption, quantity)
                checkProductItems()
                productsList.style.display = "flex"
                resetForm()
            }
        })
    </script>

    <!-- Sprawdzanie czy w liście znajduje się jakis produkt -->
    <script>
        const form = document.querySelector("form")

        form.addEventListener("input", checkProductItems)
        form.addEventListener("submit", (event) => {
            const productItems = document.querySelectorAll(".product-item-input")
            if(productItems.length === 0) {
                event.preventDefault()
                alert("Dodaj przynajmniej jeden produkt!")
            }
        })

        window.addEventListener("load", checkProductItems)
    </script>
</body>
</html>