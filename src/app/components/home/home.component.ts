import { Component, ChangeDetectorRef  } from '@angular/core';
import { ChildComponent } from './child/child.component';
import { RealEstateService } from 'src/app/services/real_estate/real-estate.service';
import { firstValueFrom } from 'rxjs';
import {FilterRealEstate} from "../../enum/filter-real-estate";
import { City } from 'src/app/enum/city';
import { RealEstate } from 'src/app/enum/real-estate';
import { RealEstateCardComponent } from '../real-estate-card/real-estate-card.component';
@Component({
  selector: 'app-home',
  templateUrl: './home.component.html',
  styleUrls: ['./home.component.scss']
})
export class HomeComponent {
  constructor(private realEstateService: RealEstateService) { }
  childMessage!: FilterRealEstate;
  realEstateArray :RealEstate[] = [];
  pagination: number = 0;
  realEstateCount!:number;
  ngOnInit(){

  }
   async receiveMessage(message: FilterRealEstate) {
  
    this.childMessage = message;
    let city1 = this.childMessage.city.map((item: City) => item.id).join(', ');
  
    console.log(city1);
 
    firstValueFrom(await this.realEstateService.getAllRealEstates({title: this.childMessage.title, type: this.childMessage.type, city: city1}))
    .then((data:any) => {
      if(data.success){
        this.realEstateArray = data.data;
        console.log(this.realEstateArray);
        this.pagination=0;
        this.realEstateCount=this.realEstateArray.length
 
      }
    })
  }
  receivePage(event: Event) {
    this.pagination = Number(event)
  }
}
