async function updateUI() {
    try {

        const res = await fetch('../get_user_data.php');
        if (!res.ok) throw new Error("Błąd pobierania danych z PHP");

        const data = await res.json();
        

        const totalExp = data.exp || 0;
        const balance = data.balance || 0;


        let level = 1;
        let expRequired = 100; 
        let currentLevelStart = 0; 
        let threshold = 100; 

        while (totalExp >= threshold) {
            currentLevelStart = threshold;
            level++;
            expRequired += 100; 
            threshold += expRequired;
        }

        const expInCurrentLevel = totalExp - currentLevelStart;
        const percentage = (expInCurrentLevel / expRequired) * 100;


        const lvlNum = document.getElementById('lvl-num');
        const currExp = document.getElementById('current-xp');
        const maxExp = document.getElementById('max-xp');
        const barFill = document.getElementById('xp-bar-fill');
        const moneyAmt = document.getElementById('money-amount');

        if (lvlNum) lvlNum.textContent = level;
        if (currExp) currExp.textContent = expInCurrentLevel;
        if (maxExp) maxExp.textContent = expRequired;
        if (barFill) barFill.style.width = percentage + "%";
        if (moneyAmt) moneyAmt.textContent = balance.toLocaleString();

    } catch (error) {
        console.error("Błąd aktualizacji UI:", error.message);
    }
}

document.addEventListener('DOMContentLoaded', updateUI);