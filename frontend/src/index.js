import React, { useEffect } from 'react';
import ReactDOM from 'react-dom';
import './index.css';
import App from './App';
import Navbar from './Navbar';
import FlightOptions from './FlightOptions';
import FlightForm from './FlightForm';
import reportWebVitals from './reportWebVitals';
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

const navbarContainer = document.getElementById('navbar-container');
if (navbarContainer) {
  ReactDOM.createRoot(navbarContainer).render(<Navbar />);
}

const flightOptionsContainer = document.getElementById('flight-options-container');
if (flightOptionsContainer) {
  ReactDOM.createRoot(flightOptionsContainer).render(<FlightOptions />);
}

const flightFormContainer = document.getElementById('flight-form-container'); 
if (flightFormContainer) {
  ReactDOM.createRoot(flightFormContainer).render(<FlightForm />);
}

const flightStatus = document.getElementById('flight-status'); 
if (flightStatus) {
  ReactDOM.createRoot(flightStatus).render(<FlightStatus/>);
}

const footer = document.getElementById('footer');
if (footer) {
  ReactDOM.createRoot(footer).render(<Footer/>);
}
reportWebVitals();