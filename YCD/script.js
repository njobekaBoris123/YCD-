function getWeather() {
  const city = document.getElementById("city").value;
  const apiKey = "6893fbf2f7d068000836f8cf"; //MY weather App
  const url = `https://api.openweathermap.org/data/2.5/weather?q=${encodeURIComponent(city)}&appid=${apiKey}&units=metric`;

  fetch(url)
    .then(response => {
      if (!response.ok) {
        throw new Error("City not found");
      }
      return response.json();
    })
    .then(data => {
      if (data.main && data.weather) {
        const weatherHTML = `
          <p><strong>Temperature:</strong> ${data.main.temp} °C</p>
          <p><strong>Humidity:</strong> ${data.main.humidity} %</p>
          <p><strong>Weather:</strong> ${data.weather[0].description}</p>
        `;
        document.getElementById("weatherResult").innerHTML = weatherHTML;
      } else {
        document.getElementById("weatherResult").innerHTML = "City not found.";
      }
    })
    .catch(error => {
      document.getElementById("weatherResult").innerHTML = "Failed to fetch weather. Check town name.";
      console.error("Error:", error);
    });
}
