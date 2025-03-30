import React, { useEffect } from 'react';
import ReactDOM from 'react-dom';
import './index.css';
import App from './App';
import Navbar from './Navbar';
import FlightOptions from './FlightOptions';
import FlightForm from './FlightForm';  // Zaimportuj FlightForm
import reportWebVitals from './reportWebVitals'; // Zaimportuj reportWebVitals
import FlightStatus from './FlightStatus';
import Footer from './Footer'; 

function Main() {
  useEffect(() => {
    if (window.navigator.userAgent.toLowerCase().includes('electron')) {
      document.body.classList.add('electron-app');
    }
  }, []);

  return <App />;
}

// Renderowanie Navbar w obu kontenerach
const navbarContainer = document.getElementById('navbar-container');
if (navbarContainer) {
  ReactDOM.createRoot(navbarContainer).render(<Navbar />);
}

const flightOptionsContainer = document.getElementById('flight-options-container');
if (flightOptionsContainer) {
  ReactDOM.createRoot(flightOptionsContainer).render(<FlightOptions />);
}

const flightFormContainer = document.getElementById('flight-form-container'); // Dodaj kontener dla FlightForm
if (flightFormContainer) {
  ReactDOM.createRoot(flightFormContainer).render(<FlightForm />);  // Renderowanie FlightForm
}

const flightStatus = document.getElementById('flight-status'); // Dodaj kontener dla FlightForm
if (flightStatus) {
  ReactDOM.createRoot(flightStatus).render(<FlightStatus/>);  // Renderowanie FlightForm
}

const footer = document.getElementById('footer'); // Dodaj kontener dla FlightForm
if (footer) {
  ReactDOM.createRoot(footer).render(<Footer/>);  // Renderowanie FlightForm
}
// Monitorowanie wydajności (opcjonalne)
reportWebVitals();
