import React from 'react';
import { BrowserRouter as Router, Route, Routes } from 'react-router-dom';
import Navbar from './Navbar';
import FlightOptions from './FlightOptions';
import FlightForm from './FlightForm';
import FlightStatus from './FlightStatus';
import Footer from './Footer'; 

const App = () => {
  return (
    <Router>
      <Navbar />
      
      <div>
        <Routes>
          <Route path="/flight-options" element={<FlightOptions />} />

          <Route path="/flight-form" element={<FlightForm />} />
          
          <Route path="/flight-status" element={<FlightStatus />} />
        </Routes>
      </div>
      
      <Footer />
    </Router>
  );
}

export default App;
