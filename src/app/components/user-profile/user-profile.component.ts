import { Component, OnInit } from '@angular/core';
import { firstValueFrom } from 'rxjs';
import { AuthService } from 'src/app/services/auth.service';
import { RealEstateService } from 'src/app/services/real_estate/real-estate.service';
import { RealEstate } from 'src/app/enum/real-estate';
import { RealEstateCardComponent } from '../real-estate-card/real-estate-card.component';
import { Router } from '@angular/router';
@Component({
  selector: 'app-user-profile',
  templateUrl: './user-profile.component.html',
  styleUrls: ['./user-profile.component.scss']
})
export class UserProfileComponent implements OnInit{
  user!: any;
  realEstates!: RealEstate[];
  constructor(private auth:AuthService, private realEstateService: RealEstateService
   , private router:Router
  ){}

  ngOnInit(){
    this.user = this.auth.getCurrentUser()
    firstValueFrom(this.realEstateService.getRealEstateByOwner(this.user.user_id))
    .then((data)=> {this.realEstates = data.data;  })
  
  }
  logout(){
    this.auth.logout();
    this.router.navigate([''])
  }
}
