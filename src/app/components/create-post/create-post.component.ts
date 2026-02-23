import { Component,  } from '@angular/core';
import { FormGroup, FormControl, Validators } from '@angular/forms';
import { RealEstateService } from 'src/app/services/real_estate/real-estate.service';
import { firstValueFrom } from 'rxjs';
import {PreviewImagesComponent} from "../preview-images/preview-images.component";
import {  Router} from '@angular/router';

@Component({
  selector: 'app-create-post',
  templateUrl: './create-post.component.html',
  styleUrls: ['./create-post.component.scss']
})
export class CreatePostComponent {
  constructor(
    private router:Router,
    private realEstateService: RealEstateService) {}
    showImagePreview:boolean=false;

    close(){
      this.showImagePreview=false;
    }
  myForm = new FormGroup({
    title: new FormControl('', [Validators.required]),
    city: new FormControl('', [Validators.required]),
    adresa: new FormControl('', [Validators.required]),
    tipObjekta: new FormControl('', [Validators.required]),
    numberrooms: new FormControl('', [
      Validators.required,
      Validators.min(0.5),
      Validators.max(10)
    ]),
    terasa: new FormControl('', [Validators.required]), 
    kvadratura: new FormControl('', [
      Validators.required,
      Validators.min(1)
    ]),
    cena: new FormControl('', [
      Validators.required,
      Validators.min(0)
    ]),
    dodatniopis: new FormControl(''),
    images: new FormControl<File[]>([])
  });
    type: any = "";
    city: any = [];



  getPreviewImages(): string[] {
    const images = this.myForm.get('images')
      ?.value || [];
    return images.map(img => {
      if (this.isFile(img)) {
        return URL.createObjectURL(img);
      } 
      return '';
    });
  }
  open():void{
    this.showImagePreview=true;
  }

      isFile(item: any): item is File {
    return item instanceof File;
  }
  isExistingImage(item: any): item is {
    id: number
    , location: string
  } {
    return item && typeof item === 'object' && 'id' in item && 'location' in item;
  }
  async ngOnInit() {
    firstValueFrom(await this.realEstateService.getAllCities())
        .then((data:any) => {
          if(data.success){
            this.city = data.data;
                    console.log(this.city);
          }
    
        })
    
    
        firstValueFrom(await this.realEstateService.getType())
        .then((data:any) => {
          if(data.success){
            this.type = data.data;
          }
    
        })


  }

private fileToBase64(file: File): Promise<string> {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = () => resolve(reader.result as string);
    reader.onerror = err => reject(err);
    reader.readAsDataURL(file);
  });
}

  async submit() {
    if (this.myForm.invalid) {
      this.myForm.markAllAsTouched();    
    }
  else{
     const formValue = this.myForm.value
      const files: File[] = formValue.images || [];
  const base64Images: string[] = await Promise.all(
    files.map(file => this.fileToBase64(file))
  );

 const payload = {
    title: this.myForm.get('title')?.value,
    city: this.myForm.get('city')?.value,
    adress: this.myForm.get('adresa')?.value,
    typeObject: this.myForm.get('tipObjekta')?.value,
    numberOfRooms: this.myForm.get('numberrooms')?.value,
    area: this.myForm.get('kvadratura')?.value,
    price: this.myForm.get('cena')?.value,
    description: this.myForm.get('dodatniopis')?.value,
    terrace: this.myForm.get('terasa')?.value == "Da"? true : false,
     
  };
      firstValueFrom(await this.realEstateService.createRealEstate(payload)).then((data:any) => {

        if(data.success){
          base64Images.forEach(async (img)=>{
            try{
              firstValueFrom(await this.realEstateService.postImages(data.data, {location:img, id_post:data.data, alt:"alttext"}))
              
            }catch(err){
                console.log(err);

            }
      
          })
          this.router.navigate(['']);

        }
      })
  }
}


  getStyles() {
  return {
    'display': this.showImagePreview ? 'block' : 'none',
    width: '100vw',
    position:'absolute',
    top:'0px',
    left:'0px',

  };
}



 previewUrls: string[] = [];  
  selectedFiles: File[] = [];  
onFileSelected(event: Event) {
  const input = event.target as HTMLInputElement;
  if (input.files) {
    const newFiles = Array.from(input.files);

    const current = this.myForm.get('images')?.value ?? [];
    const merged = [...current, ...newFiles];

    this.myForm.patchValue({ images: merged });
    this.myForm.get('images')?.updateValueAndValidity();
  }
}

RemoveImage(index: number) {
  const images = this.myForm.get('images')?.value ?? [];
  const updated = images.filter((_: any, i: number) => i !== index);
  this.myForm.patchValue({ images: updated });
  this.myForm.get('images')?.updateValueAndValidity();
}
 
}