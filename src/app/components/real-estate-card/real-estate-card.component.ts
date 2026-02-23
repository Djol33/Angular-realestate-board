import { Component,OnInit , Input} from '@angular/core';
import { firstValueFrom } from 'rxjs';
import { RealEstate } from 'src/app/enum/real-estate';
import { RealEstateService } from 'src/app/services/real_estate/real-estate.service';

@Component({
  selector: 'app-real-estate-card',
  templateUrl: './real-estate-card.component.html',
  styleUrls: ['./real-estate-card.component.scss']
})
export class RealEstateCardComponent implements OnInit {
  @Input() apartment!: RealEstate;
  constructor(private realEstateService: RealEstateService) { }
  image:any;
  async ngOnInit() {
     firstValueFrom(await this.realEstateService.getRealEstateImageById(this.apartment.id)).then((img)=>{
  
      if(img.data.images.length){

        this.image="http://localhost:80/"+img.data.images[0].location;

      }
      else{
        this.image="http://localhost:4200/assets/images/no_image.jpg";
      }
    });
  }

}
