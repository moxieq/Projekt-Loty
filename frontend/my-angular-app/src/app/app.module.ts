import { NgModule } from '@angular/core';
import { BrowserModule } from '@angular/platform-browser';
import { CommonModule } from '@angular/common';  // Import CommonModule
import { FormsModule } from '@angular/forms';  // Import FormsModule

import { AppComponent } from './app.component';
import { DatePickerComponent } from './date-picker/date-picker.component';

@NgModule({
  declarations: [
    AppComponent,
    DatePickerComponent // Upewnij się, że DatePickerComponent jest w deklaracjach
  ],
  imports: [
    BrowserModule,    // Podstawowy moduł
    CommonModule,     // Zawiera dyrektywy jak *ngIf, *ngFor i pipe 'date'
    FormsModule       // Konieczne dla ngModel
  ],
  providers: [],
  bootstrap: [AppComponent]
})
export class AppModule { }
