import { Component } from '@angular/core';
import { Router,NavigationStart } from '@angular/router';
import { AuthService } from 'src/app/services/auth.service';
import { filter } from 'rxjs/operators';
@Component({
  selector: 'app-header',
  templateUrl: './header.component.html',
  styleUrls: ['./header.component.scss']
})
export class HeaderComponent {
  menuItems: any;
  isLoggedIn!:boolean ;
  constructor(private router: Router, private authService: AuthService ) {
      
 
  }

  ngOnInit(): void {
    this.router.events
      .pipe(filter(event => event instanceof NavigationStart))
      .subscribe(() => {
        this.isLoggedIn = this.authService.isLoggedIn();
        this.menuItems = this.router.config
      .filter(route => route.data?.['showInHeader'])
      .filter(route => {
        if (route.data?.['requiresAuth'] && !this.isLoggedIn) return false;
        if (route.data?.['hideWhenAuth'] && this.isLoggedIn) return false;
        return true;
      })
      .map(route => ({
        label: route.data?.['label'],
        path: '/' + route.path
      }));
  
      });
    
  }
}
