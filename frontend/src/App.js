import React from 'react';
import { BrowserRouter as Router, Route, Routes } from 'react-router-dom'; // Importujemy Router, Route, i Routes
import Navbar from './Navbar';  // Importujemy komponent Navbar
import FlightOptions from './FlightOptions';  // Importujemy komponent FlightOptions
import FlightForm from './FlightForm';  // Importujemy FlightForm
import FlightStatus from './FlightStatus';  // Importujemy FlightStatus
import Footer from './Footer';  // Importujemy Footer

const App = () => {
  return (
    <Router>
      <Navbar /> {/* Navbar będzie widoczny na każdej stronie */}
      
      <div>
        <Routes>
          {/* Strona główna */}
          <Route path="/flight-options" element={<FlightOptions />} />

          {/* Strona formularza lotu */}
          <Route path="/flight-form" element={<FlightForm />} />
          
          {/* Strona statusu lotu */}
          <Route path="/flight-status" element={<FlightStatus />} />
        </Routes>
      </div>
      
      <Footer /> {/* Footer będzie widoczny na każdej stronie */}
    </Router>
  );
}

export default App;
