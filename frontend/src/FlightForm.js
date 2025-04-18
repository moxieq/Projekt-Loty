import React, { useState, useEffect } from 'react';

const FlightForm = () => {
  const [currentDate, setCurrentDate] = useState('');

  // Ustawienie bieżącej daty w formacie YYYY-MM-DD
  useEffect(() => {
    const today = new Date();
    const formattedDate = today.toISOString().split('T')[0];
    setCurrentDate(formattedDate);
    console.log(formattedDate);  // Zobacz, co jest wyświetlane w konsoli
  }, []);

  return (
    <form action="http://localhost/programowanie/projektLoty/frontend/public/szukajLotow.php" method="POST">
      <div id="container3">
        <div id="gdzie" className="box2">
          <strong>GDZIE?</strong>
          <input
            type="text"
            className="pole"
            placeholder="Twój Kierunek"
            id="gdzie"
            name="gdzie"
          />
        </div>
        <div id="skad" className="box2">
          <strong>SKĄD?</strong>
          <input
            type="text"
            className="pole"
            placeholder="Polska..."
            id="skad"
            name="skad"
          />
        </div>

        <div id="odkiedy" className="box2">
          <strong>OD KIEDY?</strong>
          <input
            type="date"
            className="pole"
            placeholder="1 Maj 2025"
            name="odkiedy"
            min={currentDate} // Ustawienie daty minimalnej
          />
        </div>

        <div id="dokiedy" className="box2">
          <strong>DO KIEDY?</strong>
          <input
            type="date"
            className="pole"
            placeholder="5 Maj 2025"
            name="dokiedy"
            min={currentDate} // Ustawienie daty minimalnej
          />
        </div>

        <button id="szukaj">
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
            className="icon icon-tabler icons-tabler-outline icon-tabler-arrow-right"
          >
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M5 12l14 0" />
            <path d="M13 18l6 -6" />
            <path d="M13 6l6 6" />
          </svg>
        </button>
      </div>
    </form>
  );
};

export default FlightForm;