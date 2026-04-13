let editingId = null;

function loadCategories() {
    fetch("/admin/categories/list")
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(cat => {
                html += `<div>
                    <h3>${cat.name}</h3>
                    <button onclick="editCategory(${cat.id})">Edit</button>
                    <button onclick="deleteCategory(${cat.id})">Delete</button>
                </div>`;
            });
            document.getElementById("categoriesGrid").innerHTML = html;
        });
}

function editCategory(id) {
    fetch(`/admin/categories/${id}`)
        .then(res => res.json())
        .then(cat => {
            editingId = cat.id;
            document.getElementById("categoryName").value = cat.name;
            openModal();
        });
}

function deleteCategory(id) {
    if(!confirm("Delete?")) return;
    fetch(`/admin/categories/${id}`, {method:'DELETE', headers:{'X-CSRF-TOKEN': csrf}})
        .then(()=>loadCategories());
}

document.getElementById("categoryForm").addEventListener("submit", e=>{
    e.preventDefault();
    const url = editingId ? `/admin/categories/${editingId}` : "/admin/categories";
    const method = editingId ? "PUT" : "POST";
    fetch(url,{
        method: method,
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf},
        body: JSON.stringify({name: document.getElementById("categoryName").value})
    }).then(()=>{closeModal(); loadCategories();});
});

loadCategories();
