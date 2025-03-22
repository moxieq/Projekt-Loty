import { Component } from '@angular/core';

@Component({
  selector: 'app-date-picker',
  templateUrl: './date-picker.component.html',
  styleUrls: ['./date-picker.component.css']
})
export class DatePickerComponent {
  // Zmienna przechowująca daty jako obiekty Date
  selectedDates: { odkiedy: Date, dokiedy: Date } = {
    odkiedy: new Date('2025-05-01'),  // Początkowa data w formacie Date
    dokiedy: new Date('2025-05-05')   // Początkowa data w formacie Date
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
