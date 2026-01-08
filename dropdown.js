function loadPositions(departmentId){
    const positionSelect = document.getElementById("position");
    if (!positionSelect) return;

    if (!departmentId) {
        positionSelect.innerHTML = '<option value="" disabled selected>Select Position</option>';
        positionSelect.disabled = true;
        return;
    }

    positionSelect.innerHTML = '<option>Loading...</option>';
    positionSelect.disabled = true;

    fetch("get_position.php?department_id=" + encodeURIComponent(departmentId))
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok');
            return res.json();
        })
        .then(data => {
            positionSelect.innerHTML = '<option value="" disabled selected>Select Position</option>';
            data.forEach(p => {
                const op = document.createElement("option");
                op.value = p.position_id;
                op.textContent = p.position;
                positionSelect.appendChild(op);
            });
            positionSelect.disabled = false;
        })
        .catch(err => {
            console.error('Failed to load positions:', err);
            positionSelect.innerHTML = '<option value="" disabled selected>Error loading positions</option>';
            positionSelect.disabled = true;
        });
}
