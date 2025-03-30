// src/FlightStatus.js
import React from 'react';

const FlightStatus = () => {
  return (
    <div id="container4">
      <div id="statusLotu" style={{ marginLeft: '150px' }}>
        <button className="box3">
          Status Lotu 
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth="2"
            strokeLinecap="round"
            strokeLinejoin="round"
            className="icon icon-tabler icons-tabler-outline icon-tabler-circle-arrow-right"
          >
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M12 3a9 9 0 1 0 0 18a9 9 0 0 0 0 -18" />
            <path d="M16 12l-4 -4" />
            <path d="M16 12h-8" />
            <path d="M12 16l4 -4" />
          </svg>
        </button>
        <div id="flightStatus"></div> 
        {/* Tutaj będzie wyświetlany status lotu */}
      </div>
    </div>
  );
};

export default FlightStatus;