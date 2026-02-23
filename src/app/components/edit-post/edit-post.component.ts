import {
  Component
} from '@angular/core';
import {
  FormGroup
  , FormControl
  , Validators
} from '@angular/forms';
import {
  RealEstateService
} from 'src/app/services/real_estate/real-estate.service';
import {
  
   firstValueFrom
} from 'rxjs';
import {
  PreviewImagesComponent
} from "../preview-images/preview-images.component";
import {
  ActivatedRoute, Router
} from '@angular/router';
@Component({
  selector: 'app-edit-post'
  , templateUrl: './edit-post.component.html'
  , styleUrls: ['./edit-post.component.scss']
})
export class EditPostComponent {
  constructor(private realEstateService: RealEstateService
    , private Router: ActivatedRoute,
    private Route: Router
  ) {}
  showImagePreview: boolean = false;
  
  
 
  myForm = new FormGroup({
    title: new FormControl('', [Validators.required])
    , city: new FormControl('', [Validators.required])
    , adresa: new FormControl('', [Validators.required])
    , tipObjekta: new FormControl('', [Validators.required])
    , numberrooms: new FormControl('', [
      Validators.required
      , Validators.min(0.5)
      , Validators.max(10)
    ])
    , terasa: new FormControl('', [Validators.required])
    , kvadratura: new FormControl('', [
      Validators.required
      , Validators.min(1)
    ])
    , cena: new FormControl('', [
      Validators.required
      , Validators.min(0)
    ])
    , dodatniopis: new FormControl('')
    , images: new FormControl < (File | {
      id: number
      , location: string
    })[] > ([])
  });
  type: any = "";
  city: any = [];
  ShowCarousel() {
    if(this.showImagePreview) 
    this.showImagePreview = false;
  else this.showImagePreview=true;
  }
  async ngOnInit() {
    firstValueFrom(await this.realEstateService.getAllCities())
      .then((data: any) => {
        if (data.success) {
          this.city = data.data;
          
        }
        
      })
    
    
    firstValueFrom(await this.realEstateService.getType())
      .then((data: any) => {
        if (data.success) {
          this.type = data.data;
        }
        
      })
    firstValueFrom(await this.realEstateService.getRealEstateById(this.Router.snapshot.paramMap.get('id') ?? ""))
      .then((data: any) => {
        if (data.success) {
          this.myForm.patchValue({
            title: data.data.title
            , city: data.data.city
            , adresa: data.data.adress
            , tipObjekta: data.data.typeObject
            , numberrooms: data.data.numberOfRooms
            , terasa: data.data.terrace ? "Da" : "Ne"
            , kvadratura: data.data.area
            , cena: data.data.price
            , dodatniopis: data.data.description
            , images: data.data.images?.map((img: {
              id: number
              , location: string
            }) => ({
              id: img.id
              , location: 'http://localhost:80/' + img.location
            })) || []
          });
        }
      })
    
    
    
  }
  close() {
    this.showImagePreview = false;
  }
  isFile(item: any): item is File {
    return item instanceof File;
  }
  getPreviewImages(): string[] {
    const images = this.myForm.get('images')
      ?.value || [];
    return images.map(img => {
      if (this.isFile(img)) {
        return URL.createObjectURL(img);
      } else if (this.isExistingImage(img)) {
        return img.location;
      }
      return '';
    });
  }
 
  isExistingImage(item: any): item is {
    id: number
    , location: string
  } {
    return item && typeof item === 'object' && 'id' in item && 'location' in item;
  }
  private fileToBase64(file: File): Promise < string > {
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
    } else {
      const formValue = this.myForm.value;
      
 
      const payload = {
        title: this.myForm.get('title')
          ?.value
        , city: this.myForm.get('city')
          ?.value
        , adress: this.myForm.get('adresa')
          ?.value
        , typeObject: this.myForm.get('tipObjekta')
          ?.value
        , numberOfRooms: this.myForm.get('numberrooms')
          ?.value
        , area: this.myForm.get('kvadratura')
          ?.value
        , price: this.myForm.get('cena')
          ?.value
        , description: this.myForm.get('dodatniopis')
          ?.value
        , terrace: this.myForm.get('terasa')
          ?.value == "Da" ? true : false
      , };
      
    firstValueFrom(await this.realEstateService.updateRealEstateById(this.Router.snapshot.paramMap.get('id') ?? "", payload))
    .then((data: any) => {

      if(data.success){
        this.Route.navigate(['']);
      }
    })
      
      
    }
  }
  
  
  getStyles() {
    return {
      'display': this.showImagePreview ? 'block' : 'none'
      , width: '100vw'
      , position: 'absolute'
      , top: '0px'
      , left: '0px',
      
    };
  }
  
  
  
  previewUrls: string[] = [];
  selectedFiles: File[] = [];
  async onFileSelected(event: Event) {
    const input = event.target as HTMLInputElement;
    if (input.files) {
      const newFiles = Array.from(input.files);
      
      const current = this.myForm.get('images')
        ?.value ?? [];
      const merged = [...current, ...newFiles];
      
      this.myForm.patchValue({
        images: merged
      });
      this.myForm.get('images')
        ?.updateValueAndValidity();
    }

    const formValue = this.myForm.value;
      
      const files: File[] = (formValue.images || [])
        .filter(
          (img): img is File => img instanceof File
        );

      
      const base64Images: string[] = await Promise.all(
        files.map(file => this.fileToBase64(file))
      );
      
     const id_post = this.Router.snapshot.paramMap.get('id') ?? "";
    for (const file of files) {
      const base64 = await this.fileToBase64(file);
      const payload = {
        location: base64,
        id_post: id_post,
        alt: file.name
      };
       firstValueFrom(await this.realEstateService.postImages(Number(id_post), payload));
    }
  }
  
  async RemoveImage(index: number) {
    const images = this.myForm.get('images')
      ?.value ?? [];
    const updated = images.filter((x: any, i: number) => i !== index);
    let indexForDelete:any = images.filter((x: any, i: number) => i === index);
    indexForDelete = indexForDelete[0].id;
    firstValueFrom( await this.realEstateService.deleteRealEstateImageById(Number(this.Router.snapshot.paramMap.get('id') ?? ""), indexForDelete)
     )   .then((data :any)=>{
      if(data.success){
        console.log("Uspesno obrisana slika")
      }
    });

    console.log(indexForDelete);
    this.myForm.patchValue({
      images: updated
    });


    this.myForm.get('images')
      ?.updateValueAndValidity();
  }
}