import { Component, Output, EventEmitter } from '@angular/core';
import { RealEstateService } from 'src/app/services/real_estate/real-estate.service';
import { FormGroup, FormControl } from '@angular/forms';
import { firstValueFrom } from 'rxjs';
import {FilterRealEstate} from "../../../enum/filter-real-estate";
@Component({
  selector: 'app-child',
  templateUrl: './child.component.html',
  styleUrls: ['./child.component.scss']
})
export class ChildComponent {

  constructor(private realEstateService: RealEstateService) { }

    search: string = "";
    type: any = "";
    city: any = [];
    selectedCities: any = [];
    selectedType: string = "1,2,3";

     @Output() messageEvent = new EventEmitter<FilterRealEstate>();
  
  async ngOnInit(): Promise<void> {
    firstValueFrom(await this.realEstateService.getAllCities())
    .then((data:any) => {
      if(data.success){
        this.city = data.data;
      }

    })


    firstValueFrom(await this.realEstateService.getType())
    .then((data:any) => {
      if(data.success){
        this.type = data.data;
      }

    })

this.emitObjToSend();
  }

  change(){
    this.emitObjToSend();
  }

  onEnter(event: KeyboardEvent) {
    if(event.key === "Enter") {
      event.preventDefault();
      const inputElement = event.target as HTMLInputElement;
      const value = inputElement.value.trim();
      if(value.length==4){
        let city = this.city.find((c: any) => c.id === parseInt(value));
        if(city){
        this.city = this.city.filter((c: any) => c.id !== parseInt(value));
          inputElement.value="";
        this.selectedCities.push(city)
          this.emitObjToSend();
        }

        
      }

  }

}

removeCity(city: any) {
  console.log(city)

  this.city.unshift(city)
  
  this.selectedCities = this.selectedCities.filter((c: any) => c.id !== city.id);
  this.emitObjToSend();
}

emitObjToSend(){

  this.messageEvent.emit(  {
      title: this.search,
      type: this.selectedType,
      city: this.selectedCities
    })
}

}