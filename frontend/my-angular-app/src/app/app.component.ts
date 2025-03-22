import { Component } from '@angular/core';

@Component({
  selector: 'app-root',
  templateUrl: './app.component.html',
  styleUrls: ['./app.component.css']
})
export class AppComponent {
  // Zmienna przechowująca daty
  selectedDates: { odkiedy: Date, dokiedy: Date } = {
    odkiedy: new Date('2025-05-01'),  
    dokiedy: new Date('2025-05-05')   
  };

  // Zmienna śledząca, które pole jest w trybie edycji
  editingDate: { odkiedy: boolean, dokiedy: boolean } = {
    odkiedy: false,
    dokiedy: false
  };

  // Funkcja uruchamiana po kliknięciu na pole daty
  data(field: keyof typeof this.selectedDates) {
    this.editingDate[field] = true; // Zmieniamy stan edycji na 'true'
  }

  // Funkcja zatrzymująca edycję po opuszczeniu inputu
  stopEditing(field: keyof typeof this.selectedDates) {
    this.editingDate[field] = false; // Kończymy edycję
  }
}
