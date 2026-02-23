import { Component } from '@angular/core';
import { Router } from '@angular/router';
import { AuthService } from 'src/app/services/auth.service';
@Component({
  selector: 'app-footer',
  templateUrl: './footer.component.html',
  styleUrls: ['./footer.component.scss']
})
export class FooterComponent {
  menuItems: any;

  constructor(private router: Router, private authService: AuthService ) {
      
 
  }

  ngOnInit(): void {
    const isLoggedIn = this.authService.isLoggedIn();
    this.menuItems = this.router.config
      .filter(route => route.data?.['showInHeader'])
      .filter(route => {
        if (route.data?.['requiresAuth'] && !isLoggedIn) return false;
        if (route.data?.['hideWhenAuth'] && isLoggedIn) return false;
        return true;
      })
      .map(route => ({
        label: route.data?.['label'],
        path: '/' + route.path
      }));
  
  }
}
