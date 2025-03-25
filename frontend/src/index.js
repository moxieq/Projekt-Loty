import React, { useEffect } from 'react';
import ReactDOM from 'react-dom/client';
import './index.css';
import App from './App';
import reportWebVitals from './reportWebVitals';
import FlightForm from './FlightForm'; // Importuj komponent formularza lotu

function Main() {
  useEffect(() => {
    if (window.navigator.userAgent.toLowerCase().includes('electron')) {
      document.body.classList.add('electron-app');
    }
  }, []);

  return <App />; // Renderowanie App, które zawiera FlightOptions
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(
  <React.StrictMode>
    <Main />
  </React.StrictMode>
);

// Renderowanie formularza lotu w osobnym elemencie
const flightFormRoot = ReactDOM.createRoot(document.getElementById('flight-form-container'));
flightFormRoot.render(
  <React.StrictMode>
    <FlightForm />
  </React.StrictMode>
);

reportWebVitals();