document.addEventListener('DOMContentLoaded', () => {
    const productsNode = document.getElementById('products-json');
    const oldProductsNode = document.getElementById('old-products-json');
    const body = document.getElementById('panier-body');

    if (!productsNode || !body) {
        return;
    }

    const productList = JSON.parse(productsNode.textContent || '[]');
    const initialCart = JSON.parse(oldProductsNode?.textContent || '[]');
    const productMap = new Map(productList.map((item) => [String(item.id), {
        id: Number(item.id),
        nom: item.nom,
        prix_vente: Number(item.prix_vente),
        quantite: Number(item.quantite),
    }]));

    const productSelect = document.getElementById('produit-select');
    const qtyInput = document.getElementById('quantite-select');
    const addBtn = document.getElementById('add-product-btn');
    const totalNode = document.getElementById('total-general');

    let cart = [];

    const normalizeCurrency = (value) =>
        new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(value) + ' DH';

    const syncNames = () => {
        cart.forEach((item, index) => {
            item.index = index;
        });
    };

    const renderCart = () => {
        syncNames();
        body.innerHTML = '';

        if (cart.length === 0) {
            body.innerHTML = '<tr class="empty-row"><td colspan="6" class="text-center muted">Aucun produit dans le panier.</td></tr>';
            totalNode.textContent = normalizeCurrency(0);
            return;
        }

        let total = 0;

        cart.forEach((item, index) => {
            const subtotal = item.quantite * item.prix_vente;
            total += subtotal;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <strong>${item.nom}</strong>
                    <input type="hidden" name="produits[${index}][produit_id]" value="${item.id}">
                </td>
                <td>${normalizeCurrency(item.prix_vente)}</td>
                <td>${item.stock}</td>
                <td>
                    <input
                        type="number"
                        min="1"
                        max="${item.stock}"
                        value="${item.quantite}"
                        name="produits[${index}][quantite]"
                        data-cart-index="${index}"
                        class="cart-qty-input"
                    >
                </td>
                <td>${normalizeCurrency(subtotal)}</td>
                <td><button type="button" class="btn btn-sm btn-danger remove-cart-item" data-cart-index="${index}">Retirer</button></td>
            `;
            body.appendChild(tr);
        });

        totalNode.textContent = normalizeCurrency(total);
    };

    const addOrUpdateItem = (productId, quantity) => {
        const product = productMap.get(String(productId));
        if (!product) {
            alert('Produit introuvable.');
            return;
        }

        quantity = Number(quantity);
        if (!Number.isInteger(quantity) || quantity <= 0) {
            alert('La quantité doit être supérieure à 0.');
            return;
        }

        if (quantity > product.quantite) {
            alert('Stock insuffisant pour ce produit.');
            return;
        }

        const existingIndex = cart.findIndex((item) => item.id === product.id);
        if (existingIndex >= 0) {
            const newQty = cart[existingIndex].quantite + quantity;
            if (newQty > product.quantite) {
                alert('La quantité demandée dépasse le stock disponible.');
                return;
            }
            cart[existingIndex].quantite = newQty;
        } else {
            cart.push({
                id: product.id,
                nom: product.nom,
                prix_vente: product.prix_vente,
                stock: product.quantite,
                quantite: quantity,
            });
        }

        renderCart();
    };

    addBtn?.addEventListener('click', () => {
        if (!productSelect.value) {
            alert('Choisissez un produit.');
            return;
        }

        addOrUpdateItem(productSelect.value, qtyInput.value || 1);
        qtyInput.value = 1;
        productSelect.value = '';
    });

    body.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof HTMLElement)) {
            return;
        }

        if (target.classList.contains('remove-cart-item')) {
            const index = Number(target.dataset.cartIndex);
            cart.splice(index, 1);
            renderCart();
        }
    });

    body.addEventListener('input', (event) => {
        const target = event.target;
        if (!(target instanceof HTMLInputElement) || !target.classList.contains('cart-qty-input')) {
            return;
        }

        const index = Number(target.dataset.cartIndex);
        const item = cart[index];
        if (!item) {
            return;
        }

        let qty = Number(target.value);
        if (!Number.isInteger(qty) || qty <= 0) {
            qty = 1;
        }

        if (qty > item.stock) {
            qty = item.stock;
        }

        cart[index].quantite = qty;
        renderCart();
    });

    if (Array.isArray(initialCart) && initialCart.length > 0) {
        initialCart.forEach((row) => {
            addOrUpdateItem(row.produit_id, row.quantite);
        });
    } else {
        renderCart();
    }
});
