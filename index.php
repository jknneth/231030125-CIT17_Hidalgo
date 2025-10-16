<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHP Exercises Dashboard</title>
<style>
  body {
    font-family: "Segoe UI", sans-serif;
    background: #cfe2f3;
    margin: 0;
    padding: 20px;
    text-align: center;
  }
  h1 { color: #333; }

  .color-picker {
    margin-bottom: 25px;
    padding: 8px;
  }

  .container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
    justify-content: center;
    max-width: 1200px;
    margin: 0 auto;
  }

  .card {
    background: #fff6d5;
    border-radius: 18px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    padding: 20px;
    transition: transform 0.2s;
    cursor: pointer;
  }

  .card:hover { transform: scale(1.03); }
  .card h2 { margin-top: 0; color: #222; font-size: 1rem; }

  .exercise {
    display: none;
    background: #fff6d5;
    border-radius: 18px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    width: 400px;
    margin: 50px auto;
    padding: 20px;
  }

  input[type="number"], input[type="text"] {
    width: 90%; padding: 6px; margin: 5px 0;
    border-radius: 6px; border: 1px solid #bbb;
  }
  button {
    margin-top: 8px; background: #6fa8dc; color: white;
    border: none; border-radius: 6px; padding: 6px 12px;
    cursor: pointer;
  }
  p { color: #333; margin: 6px 0; white-space: pre-line; }

  .back-btn {
    margin-top: 15px;
    background: #ffd966;
    border: none;
    border-radius: 6px;
    padding: 6px 12px;
    cursor: pointer;
    color: #333;
    font-weight: bold;
  }
</style>
</head>
<body>

<h1>PHP Exercises Dashboard</h1>
<input type="color" class="color-picker" id="colorPicker" value="#cfe2f3">

<div id="dashboard" class="container">
  <div class="card" onclick="openCard('intro')"><h2>1. Introduce Yourself</h2></div>
  <div class="card" onclick="openCard('math')"><h2>2. Simple Math</h2></div>
  <div class="card" onclick="openCard('bmi')"><h2>3. BMI Calculator</h2></div>
  <div class="card" onclick="openCard('rect')"><h2>4. Area & Perimeter</h2></div>
  <div class="card" onclick="openCard('temp')"><h2>5. Temperature Converter</h2></div>
  <div class="card" onclick="openCard('grade')"><h2>6. Grade Calculator</h2></div>
  <div class="card" onclick="openCard('age')"><h2>7. Age Calculator</h2></div>
  <div class="card" onclick="openCard('salary')"><h2>8. Salary Calculator</h2></div>
  <div class="card" onclick="openCard('travel')"><h2>9. Travel Cost</h2></div>
  <div class="card" onclick="openCard('currency')"><h2>10. Currency Converter</h2></div>
  <div class="card" onclick="openCard('evenodd')"><h2>11. Even or Odd</h2></div>
  <div class="card" onclick="openCard('bank')"><h2>12. Bank Account Simulation</h2></div>
</div>

<div id="exerciseContainer"></div>

<script>
const colorPicker = document.getElementById('colorPicker');
colorPicker.addEventListener('input', e => {
  document.body.style.background = e.target.value;
});

function openCard(type) {
  document.getElementById("dashboard").style.display = "none";
  let html = `<div class="exercise">`;

  switch(type){
    case 'intro':
      html += `
      <h2>Introduce Yourself</h2>
      <input type="text" id="name" placeholder="Name"><br>
      <input type="number" id="age" placeholder="Age"><br>
      <input type="text" id="hobby" placeholder="Hobby"><br>
      <input type="text" id="favColor" placeholder="Favorite Color"><br>
      <button onclick="showIntro()">Show</button>
      <p id="result"></p>`;
      break;

    case 'math':
      html += `
      <h2>Simple Math</h2>
      <input type="number" id="a" placeholder="Number A"><br>
      <input type="number" id="b" placeholder="Number B"><br>
      <button onclick="compute()">Compute</button>
      <p id="result"></p>`;
      break;

    case 'bmi':
      html += `
      <h2>BMI Calculator</h2>
      <input type="number" id="w" placeholder="Weight (kg)" step="0.1"><br>
      <input type="number" id="h" placeholder="Height (m)" step="0.01"><br>
      <button onclick="calc()">Compute</button>
      <p id="result"></p>`;
      break;

    case 'rect':
      html += `
      <h2>Area & Perimeter of Rectangle</h2>
      <input type="number" id="l" placeholder="Length"><br>
      <input type="number" id="w" placeholder="Width"><br>
      <button onclick="rectangle()">Compute</button>
      <p id="result"></p>`;
      break;

    case 'temp':
      html += `
      <h2>Temperature Converter</h2>
      <input type="number" id="c" placeholder="Celsius"><br>
      <button onclick="convertTemp()">Convert</button>
      <p id="result"></p>`;
      break;

    case 'grade':
      html += `
      <h2>Grade Calculator</h2>
      <input type="number" id="s1" placeholder="Subject 1"><br>
      <input type="number" id="s2" placeholder="Subject 2"><br>
      <input type="number" id="s3" placeholder="Subject 3"><br>
      <input type="number" id="s4" placeholder="Subject 4"><br>
      <input type="number" id="s5" placeholder="Subject 5"><br>
      <button onclick="calcGrade()">Compute</button>
      <p id="result"></p>`;
      break;

    case 'age':
      html += `
      <h2>Age Calculator</h2>
      <input type="number" id="birth" placeholder="Birth Year"><br>
      <button onclick="calcAge()">Compute</button>
      <p id="result"></p>`;
      break;

    case 'salary':
      html += `
      <h2>Salary Calculator</h2>
      <input type="number" id="rate" placeholder="Rate per Hour"><br>
      <input type="number" id="hours" placeholder="Hours Worked"><br>
      <button onclick="calcSalary()">Compute</button>
      <p id="result"></p>`;
      break;

    case 'travel':
      html += `
      <h2>Travel Cost</h2>
      <input type="number" id="distance" placeholder="Distance (km)"><br>
      <input type="number" id="costPerKm" placeholder="Cost per km"><br>
      <button onclick="calcTravel()">Compute</button>
      <p id="result"></p>`;
      break;

    case 'currency':
      html += `
      <h2>Currency Converter</h2>
      <input type="number" id="peso" placeholder="Amount in PHP"><br>
      <button onclick="convertCurrency()">Convert to USD</button>
      <p id="result"></p>`;
      break;

    case 'evenodd':
      html += `
      <h2>Even or Odd</h2>
      <input type="number" id="num" placeholder="Enter a number"><br>
      <button onclick="evenOdd()">Check</button>
      <p id="result"></p>`;
      break;

    case 'bank':
      html += `
      <h2>Bank Account Simulation</h2>
      <input type="number" id="balance" placeholder="Current Balance"><br>
      <input type="number" id="deposit" placeholder="Deposit Amount"><br>
      <input type="number" id="withdraw" placeholder="Withdraw Amount"><br>
      <button onclick="bankCompute()">Compute</button>
      <p id="result"></p>`;
      break;
  }

  html += `<button class="back-btn" onclick="goBack()">← Back to Dashboard</button></div>`;
  document.getElementById("exerciseContainer").innerHTML = html;
  document.querySelector(".exercise").style.display = "block";
}

function goBack(){
  document.getElementById("dashboard").style.display = "grid";
  document.getElementById("exerciseContainer").innerHTML = "";
}

// FUNCTIONS
function showIntro(){
  const name=document.getElementById('name').value;
  const age=document.getElementById('age').value;
  const hobby=document.getElementById('hobby').value;
  const color=document.getElementById('favColor').value;
  document.getElementById('result').innerText=`Hi, I'm ${name||'Anonymous'}, ${age||'?'} years old, I love ${hobby||'many things'} and my favorite color is ${color||'none'}.`;
}
function compute(){
  const a=+document.getElementById('a').value||0;
  const b=+document.getElementById('b').value||0;
  let text=`Addition: ${a+b}\nSubtraction: ${a-b}\nMultiplication: ${a*b}`;
  text += b!==0?`\nDivision: ${a/b}`:`\nCannot divide by zero`;
  document.getElementById('result').innerText=text;
}
function calc(){
  const w=+document.getElementById('w').value, h=+document.getElementById('h').value;
  if(!w||!h)return alert('Enter valid inputs');
  const bmi=w/(h*h);
  const status=bmi<18.5?'Underweight':bmi<25?'Normal':bmi<30?'Overweight':'Obese';
  document.getElementById('result').innerText=`BMI: ${bmi.toFixed(2)} (${status})`;
}
function rectangle(){
  const l=+document.getElementById('l').value||0, w=+document.getElementById('w').value||0;
  document.getElementById('result').innerText=`Area: ${l*w}\nPerimeter: ${(2*l)+(2*w)}`;
}
function convertTemp(){
  const c=+document.getElementById('c').value;
  const f=(c*9/5)+32;
  document.getElementById('result').innerText=`${c}°C = ${f.toFixed(2)}°F`;
}
function calcGrade(){
  const scores=[1,2,3,4,5].map(i=>+document.getElementById('s'+i).value||0);
  const avg=scores.reduce((a,b)=>a+b,0)/scores.length;
  const remarks=avg>=75?'Passed':'Failed';
  document.getElementById('result').innerText=`Average: ${avg.toFixed(2)}\nRemarks: ${remarks}`;
}
function calcAge(){
  const birth=+document.getElementById('birth').value;
  const year=new Date().getFullYear();
  if(!birth)return alert('Enter your birth year');
  document.getElementById('result').innerText=`You are ${year-birth} years old.`;
}
function calcSalary(){
  const rate=+document.getElementById('rate').value, hrs=+document.getElementById('hours').value;
  const total=rate*hrs;
  document.getElementById('result').innerText=`Your salary is ₱${total.toFixed(2)}`;
}
function calcTravel(){
  const d=+document.getElementById('distance').value, cost=+document.getElementById('costPerKm').value;
  document.getElementById('result').innerText=`Total Travel Cost: ₱${(d*cost).toFixed(2)}`;
}
function convertCurrency(){
  const peso=+document.getElementById('peso').value;
  const usd=(peso/58).toFixed(2); // example rate
  document.getElementById('result').innerText=`₱${peso} = $${usd} USD`;
}
function evenOdd(){
  const num=+document.getElementById('num').value;
  document.getElementById('result').innerText=num%2===0?`${num} is Even`:`${num} is Odd`;
}
function bankCompute(){
  const balance=+document.getElementById('balance').value||0;
  const deposit=+document.getElementById('deposit').value||0;
  const withdraw=+document.getElementById('withdraw').value||0;
  const newBalance = balance + deposit - withdraw;
  document.getElementById('result').innerText=`Your updated balance is ₱${newBalance.toFixed(2)}.`;
}
</script>

</body>
</html>
