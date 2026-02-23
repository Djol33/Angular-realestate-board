import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { SharedModule } from '../shared/shared.module';
import { RealEstateComponent } from 'src/app/components/real-estate/real-estate.component';
import { HideEmailPipe } from 'src/app/Pipes/hide-email.pipe';

@NgModule({
  declarations: [RealEstateComponent,HideEmailPipe],
  imports: [
    CommonModule,SharedModule,
  ],
  exports:[]
})
export class SingleRealEstateModule { }
