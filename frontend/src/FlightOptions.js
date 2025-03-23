import React, { useState } from 'react';

const FlightOptions = () => {
  const [selectedOption, setSelectedOption] = useState(null);

  const handleOptionChange = (option) => {
    setSelectedOption(option);
  };

  return (
    <div id="container2">
      <button
        className="box"
        onClick={() => handleOptionChange('twojKierunek')}
        style={{
          backgroundColor: selectedOption === 'twojKierunek' ? 'black' : 'rgba(255, 255, 255, 0.2)', // Czarny po kliknięciu
          color: selectedOption === 'twojKierunek' ? 'white' : 'black', // Biały tekst po kliknięciu
        }}
      >
        DWIE STRONY
      </button>
      <button
        className="box"
        onClick={() => handleOptionChange('jednaStrona')}
        style={{
          backgroundColor: selectedOption === 'jednaStrona' ? 'black' : 'rgba(255, 255, 255, 0.2)', // Czarny po kliknięciu
          color: selectedOption === 'jednaStrona' ? 'white' : 'black', // Biały tekst po kliknięciu
          marginLeft: '10px',
        }}
      >
        JEDNĄ STRONĘ
      </button>
    </div>
  );
}

export default FlightOptions;
