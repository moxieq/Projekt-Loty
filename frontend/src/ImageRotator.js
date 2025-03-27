import React, { useState, useEffect } from "react";

const BackgroundImageRotator = () => {
  const images = ["img/img1.jpg", "img/img2.jpg", "img/img3.jpg"];
  const [currentIndex, setCurrentIndex] = useState(0);

  useEffect(() => {
    const intervalId = setInterval(() => {
      setCurrentIndex((prevIndex) => (prevIndex + 1) % images.length);
    }, 5000); // Zmiana tła co 5 sekund

    // Ustawienie pierwszego tła
    document.body.style.backgroundImage = `url(${images[currentIndex]})`;
    document.body.style.backgroundSize = "cover";
    document.body.style.backgroundPosition = "center";
    document.body.style.backgroundRepeat = "no-repeat";
    document.body.style.transition = "background-image 1s ease-in-out";

    return () => clearInterval(intervalId); // Wyczyść interval po zakończeniu
  }, [currentIndex]);

  return <div>Background Image Rotator</div>;
};

export default BackgroundImageRotator;