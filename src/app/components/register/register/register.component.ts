import { Component, OnInit } from '@angular/core';
import { AuthService } from '../../../services/auth.service';
import { Router } from '@angular/router';

@Component({
  selector: 'app-register',
  templateUrl: './register.component.html',
  styleUrls: ['./register.component.scss']
})
export class RegisterComponent implements OnInit {
  fName: string = "";
  lName: string = "";
  email: string = "";
  password: string = "";
  loading = false;
  errorMessage = '';

  constructor(
    private authService: AuthService, 
    private router: Router
  ) {}

  ngOnInit(): void {
     if (this.authService.isLoggedIn()) {
      this.router.navigate(['/profile']);
    }
  }

  async register(): Promise<void> {
    if (!this.fName || !this.lName || !this.email || !this.password) {
      this.errorMessage = 'Please fill in all fields';
      return;
    }

    if (this.password.length < 6) {
      this.errorMessage = 'Password must be at least 6 characters long';
      return;
    }

    this.loading = true;
    this.errorMessage = '';

    try {
      const response = await this.authService.register({
        f_name: this.fName,
        l_name: this.lName,
        email: this.email,
        password: this.password
      }).toPromise();

      if (response && response.success) {
        console.log('Registration successful:', response);
        this.router.navigate(['/profile']);
      } else {
        this.errorMessage = response?.message || 'Registration failed';
      }
    } catch (error: any) {
      console.error('Registration error:', error);
      this.errorMessage = error.error?.message || 'Registration failed. Please try again.';
    } finally {
      this.loading = false;
    }
  }
}
