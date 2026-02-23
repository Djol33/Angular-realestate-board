import { Component } from '@angular/core';
import { RealEstateService } from 'src/app/services/real_estate/real-estate.service';
import { RealEstate } from 'src/app/enum/real-estate';
import { firstValueFrom } from 'rxjs';
import { ActivatedRoute } from '@angular/router';
import { HideEmailPipe } from 'src/app/Pipes/hide-email.pipe';
import { AuthService} from 'src/app/services/auth.service';
import { PreviewImagesComponent } from '../preview-images/preview-images.component';
 import { Router } from '@angular/router';
@Component({
  selector: 'app-real-estate',
  templateUrl: './real-estate.component.html',
  styleUrls: ['./real-estate.component.scss']
})
export class RealEstateComponent {
  apartment!: RealEstate;
  id:string="";
  logged:boolean=false;
  userId?:number;
  showImagePreview:boolean=false;
  imageUrls:string[] | undefined=[];
  constructor(private realEstateService:RealEstateService, private route: ActivatedRoute, 
    private auth:AuthService,       private router: Router) {}
  getStyles() {
  return {
    'display': this.showImagePreview ? 'block' : 'none',
    width: '100vw',
    position:'absolute',
    top:'0px',
    left:'0px',

  };
}
close(){
  this.showImagePreview=false;
}
async delete(){
  firstValueFrom(await this.realEstateService.deleteRealEstateById(this.id)).then((data)=>{
    if(data.success){
      this.router.navigate(['']);
    }

  })

}
  async ngOnInit(): Promise<void> {
      this.id = this.route.snapshot.paramMap.get('id') ?? "";
      console.log(this.id);
       firstValueFrom(await this.realEstateService.getRealEstateById(this.id)).then((data)=>{
    
        this.apartment=data.data;
        this.imageUrls = this.apartment.images?.map(img => 'http://localhost:80/' + img.location);
      });
      firstValueFrom(await this.auth.getId()).then((data:any)=>{
        console.log(data)
      })

       if(this.auth.isLoggedIn()){
        this.logged=true;
        this.userId = this.auth.getCurrentUser().user_id;
       }
      
  }
  displayCarousel(){
    this.showImagePreview=true;
  }

  RemoveImage(index: number) {}
  deleteRealEstate(){}
}
